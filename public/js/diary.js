(function ($) {
    'use strict';

    const config = window.diaryConfig;
    let currentPage = 1;
    let totalPages = 1;
    let searchTimer;
    let moodChart;

    function renderPagination(data) {
        currentPage = data.current_page;
        totalPages = data.total_pages;
        $('#previousDiaryPage').prop('disabled', currentPage <= 1);
        $('#nextDiaryPage').prop('disabled', currentPage >= totalPages);
        $('#diaryPageInfo').text(
            data.total_records === 0
                ? 'No entries found'
                : `Showing ${data.first_record}-${data.last_record} of ${data.total_records} entries`
        );

        const pageButtons = [];
        for (let page = 1; page <= totalPages; page += 1) {
            pageButtons.push(
                $('<button>', {
                    type: 'button',
                    class: `btn ${page === currentPage ? 'btn-primary' : 'btn-outline-primary'}`,
                    text: page,
                    'data-page': page,
                    'aria-label': `Go to diary page ${page}`,
                    'aria-current': page === currentPage ? 'page' : null
                })
            );
        }
        $('#diaryPageNumbers').empty().append(pageButtons);
    }

    function loadEntries(page) {
        const search = $.trim($('#diarySearch').val());
        const action = search === '' ? 'fetch_entries' : 'live_search';

        $('#diaryEntriesContainer').addClass('diary-loading').attr('aria-busy', 'true');
        return $.getJSON(config.serverUrl, {
            action: action,
            page: page || 1,
            search: search,
            mood_filter: $('#moodFilter').val(),
            sort_order: $('#sortOrder').val()
        }).done(function (response) {
            if (!response.success) {
                return;
            }
            $('#diaryEntriesContainer').html(response.html);
            renderPagination(response);
        }).fail(function (request) {
            const message = request.responseJSON && request.responseJSON.message
                ? request.responseJSON.message
                : 'The diary entries could not be loaded.';
            $('#diaryEntriesContainer').html(
                $('<div>', { class: 'col-12' }).append(
                    $('<div>', { class: 'alert alert-danger', role: 'alert', text: message })
                )
            );
            $('#diaryPageInfo').text('Unable to load entries');
        }).always(function () {
            $('#diaryEntriesContainer').removeClass('diary-loading').attr('aria-busy', 'false');
        });
    }

    function liveSearch() {
        clearTimeout(searchTimer);
        searchTimer = setTimeout(function () {
            loadEntries(1);
        }, 250);
    }

    function updateSummary(summary) {
        $('#totalDiaryEntries').text(summary.totalEntries);

        if (moodChart) {
            moodChart.data.datasets[0].data = summary.moodCounts;
            moodChart.update();
        }

        if (summary.latest) {
            $('#latestDiaryTitle').text(summary.latest.title);
            $('#latestDiaryMeta').text(summary.latest.meta);
            $('#latestDiaryPreview').text(summary.latest.preview);
            $('#latestDiaryRead').attr('href', `view_diary.php?id=${summary.latest.id}`).removeClass('d-none');
        } else {
            $('#latestDiaryTitle').text('No entry yet');
            $('#latestDiaryMeta').text('—');
            $('#latestDiaryPreview').text('Create your first reflection.');
            $('#latestDiaryRead').attr('href', '#').addClass('d-none');
        }
    }

    function initialiseChart() {
        const canvas = document.getElementById('moodChart');
        if (!canvas || typeof Chart === 'undefined') {
            return;
        }

        moodChart = new Chart(canvas, {
            type: 'doughnut',
            data: {
                labels: config.moods,
                datasets: [{
                    data: config.moodCounts,
                    backgroundColor: ['#22b573', '#3b82f6', '#94a3b8', '#8b5cf6', '#ef4444'],
                    borderColor: '#ffffff',
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'right', labels: { boxWidth: 12 } }
                }
            }
        });
    }

    $(function () {
        $('#sortOrder').val(config.sortOrder);
        initialiseChart();
        loadEntries(1);

        if (config.showDestressPrompt) {
            bootstrap.Modal.getOrCreateInstance(document.getElementById('diaryDestressModal')).show();
        }

        $('[data-diary-attachment]').on('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;

            const extension = file.name.split('.').pop().toLowerCase();
            if (!['jpg', 'jpeg', 'png', 'pdf'].includes(extension)) {
                window.alert('Unsupported file format. Please select a JPG, JPEG, PNG or PDF file.');
                this.value = '';
            }
        });

        $('#diarySearch').on('input', liveSearch);
        $('#moodFilter, #sortOrder').on('change', function () {
            if (this.id === 'sortOrder' && document.body.dataset.cookieConsent === 'accepted') {
                document.cookie = `diary_sort=${encodeURIComponent(this.value)}; path=/; SameSite=Lax`;
            }
            loadEntries(1);
        });
        $('#previousDiaryPage').on('click', function () {
            if (currentPage > 1) loadEntries(currentPage - 1);
        });
        $('#nextDiaryPage').on('click', function () {
            if (currentPage < totalPages) loadEntries(currentPage + 1);
        });
        $('#diaryPageNumbers').on('click', 'button', function () {
            loadEntries(Number($(this).data('page')));
        });
        $('#diaryEntriesContainer').on('click', '.delete-diary-entry', function () {
            if (!window.confirm('Delete this diary entry and its attachment?')) {
                return;
            }

            const button = $(this).prop('disabled', true);
            $.post(config.serverUrl, {
                action: 'delete',
                entry_id: button.data('entry-id'),
                csrf_token: config.csrfToken
            }, null, 'json').done(function (response) {
                if (response.success) {
                    updateSummary(response.summary);
                    loadEntries(currentPage);
                }
            }).fail(function (request) {
                const message = request.responseJSON && request.responseJSON.message
                    ? request.responseJSON.message
                    : 'The diary entry could not be deleted.';
                window.alert(message);
                button.prop('disabled', false);
            });
        });
    });

    window.loadEntries = loadEntries;
    window.liveSearch = liveSearch;
})(jQuery);
