const data = window.dashboardData;

const money = (value) => '$' + Number(value).toLocaleString(undefined, {
  minimumFractionDigits: 2,
  maximumFractionDigits: 2
});


// ======================================================
// CATEGORY SETTINGS
// ======================================================

const categories = {
  income: [
    'Salary',
    'Allowance',
    'Bonus',
    'Freelance',
    'Investment',
    'Gift',
    'Others'
  ],

  expense: [
    'Groceries',
    'Housing',
    'Transportation',
    'Dining',
    'Entertainment',
    'Shopping',
    'Utilities',
    'Medical',
    'Education',
    'Travel',
    'Others'
  ]
};


// Create category options based on transaction type
function populateCategory(selectElement, type, selectedValue = '') {

  if (!selectElement) return;

  selectElement.innerHTML = '';

  // Default option
  const defaultOption = document.createElement('option');

  defaultOption.value = '';
  defaultOption.textContent = 'Select Category';
  defaultOption.disabled = true;

  if (!selectedValue) {
    defaultOption.selected = true;
  }

  selectElement.appendChild(defaultOption);


  // Get category list
  const categoryList = categories[type] || [];

  categoryList.forEach(category => {

    const option = document.createElement('option');

    option.value = category;
    option.textContent = category;

    if (category === selectedValue) {
      option.selected = true;
    }

    selectElement.appendChild(option);
  });


  // If editing an old transaction with a category
  // that is not inside our predefined category list,
  // keep the old value available.
  if (
    selectedValue &&
    !categoryList.includes(selectedValue)
  ) {

    const option = document.createElement('option');

    option.value = selectedValue;
    option.textContent = selectedValue;
    option.selected = true;

    selectElement.appendChild(option);
  }
}


// ======================================================
// ADD TRANSACTION CATEGORY
// ======================================================

const addType = document.getElementById('addType');
const addCategory = document.getElementById('addCategory');

if (addType && addCategory) {

  // Initial category list
  populateCategory(
    addCategory,
    addType.value
  );


  // When Income / Expense changes
  addType.addEventListener('change', () => {

    populateCategory(
      addCategory,
      addType.value
    );

  });
}


// ======================================================
// EDIT TRANSACTION CATEGORY
// ======================================================

const editType = document.getElementById('editType');
const editCategory = document.getElementById('editCategory');

if (editType && editCategory) {

  editType.addEventListener('change', () => {

    populateCategory(
      editCategory,
      editType.value
    );

  });

}


// ======================================================
// LINE CHART
// ======================================================

const lineCtx = document.getElementById('incomeExpenseChart');

if (lineCtx && window.Chart) {

  new Chart(lineCtx, {

    type: 'line',

    data: {

      labels: data.months,

      datasets: [

        {
          label: 'Income',
          data: data.income,
          borderColor: '#4aa890',
          backgroundColor: 'rgba(74,168,144,.15)',
          tension: .38,
          fill: true,
          pointRadius: 4,
          pointHoverRadius: 6,
          borderWidth: 3
        },

        {
          label: 'Expenses',
          data: data.expenses,
          borderColor: '#ef8b2f',
          backgroundColor: 'rgba(239,139,47,.11)',
          tension: .38,
          fill: true,
          pointRadius: 4,
          pointHoverRadius: 6,
          borderWidth: 3
        }

      ]
    },

    options: {

      responsive: true,

      maintainAspectRatio: false,

      interaction: {
        intersect: false,
        mode: 'index'
      },

      plugins: {

        legend: {
          position: 'top',
          labels: {
            usePointStyle: true
          }
        },

        tooltip: {

          callbacks: {

            label: ctx =>
              `${ctx.dataset.label}: ${money(ctx.parsed.y)}`

          }

        }

      },

      scales: {

        y: {

          beginAtZero: true,

          grid: {
            color: 'rgba(148,163,184,.18)'
          },

          ticks: {

            callback: value =>
              '$' + Number(value).toLocaleString()

          }

        },

        x: {

          grid: {
            color: 'rgba(148,163,184,.14)'
          }

        }

      }

    }

  });

}


// ======================================================
// EXPENSE PIE CHART
// ======================================================

const pieCtx = document.getElementById('expenseChart');

const palette = [
  '#2f8f83',
  '#2e5f8e',
  '#527b97',
  '#f58b2f',
  '#7c97a7',
  '#6eb1d8',
  '#54a97a',
  '#9c7bd8'
];

const totalExpenses = data.categoryTotals.reduce(
  (sum, value) => sum + Number(value),
  0
);


if (pieCtx && window.Chart) {

  new Chart(pieCtx, {

    type: 'pie',

    data: {

      labels: data.categories,

      datasets: [

        {

          data: data.categoryTotals,

          backgroundColor: palette,

          borderColor: '#ffffff',

          borderWidth: 2

        }

      ]

    },

    options: {

      responsive: true,

      maintainAspectRatio: false,

      plugins: {

        legend: {
          display: false
        }

      }

    }

  });

}


// ======================================================
// CATEGORY BREAKDOWN LIST
// ======================================================

const categoryList = document.getElementById('categoryList');

if (categoryList) {

  if (!data.categories.length) {

    categoryList.innerHTML =
      '<p style="color:#6b7280">No expense data for this month.</p>';

  }

  else {

    categoryList.innerHTML = data.categories.map(
      (name, index) => {

        const value =
          Number(data.categoryTotals[index]);

        const percent =
          totalExpenses
            ? ((value / totalExpenses) * 100).toFixed(0)
            : 0;

        return `

          <div class="category-item">

            <span
              class="category-color"
              style="background:${palette[index % palette.length]}"
            ></span>

            <span class="category-name">
              ${escapeHtml(name)}
            </span>

            <span class="category-percent">
              ${percent}%
            </span>

            <span class="category-amount">
              ${money(value)}
            </span>

          </div>

        `;

      }

    ).join('');

  }

}


// ======================================================
// SEARCH + TYPE FILTER
// ======================================================

const searchInput =
  document.getElementById('searchInput');

const typeFilter =
  document.getElementById('typeFilter');

const rows = [
  ...document.querySelectorAll(
    '#transactionTable tbody tr'
  )
];

const emptyState =
  document.getElementById('emptyState');


function applyFilters() {

  const q =
    (searchInput?.value || '')
      .toLowerCase()
      .trim();

  const type =
    typeFilter?.value || 'all';

  let visible = 0;


  rows.forEach(row => {

    const text =
      row.innerText.toLowerCase();

    const rowType =
      row.dataset.type;

    const show =

      (!q || text.includes(q))

      &&

      (type === 'all' || rowType === type);


    row.style.display =
      show ? '' : 'none';


    if (show) {

      visible++;

    }

  });


  if (emptyState) {

    emptyState.style.display =
      visible ? 'none' : 'block';

  }

}


searchInput?.addEventListener(
  'input',
  applyFilters
);

typeFilter?.addEventListener(
  'change',
  applyFilters
);

applyFilters();


// ======================================================
// MODAL FUNCTIONS
// ======================================================

function openModal(id) {

  const modal =
    document.getElementById(id);

  if (modal) {

    modal.classList.add('show');

    modal.setAttribute(
      'aria-hidden',
      'false'
    );

  }

}


function closeModal(id) {

  const modal =
    document.getElementById(id);

  if (modal) {

    modal.classList.remove('show');

    modal.setAttribute(
      'aria-hidden',
      'true'
    );

  }

}


// ======================================================
// OPEN ADD MODAL
// ======================================================

document
  .getElementById('openAddModal')
  ?.addEventListener(
    'click',
    () => {

      // Reset category according
      // to current selected type
      if (addType && addCategory) {

        populateCategory(
          addCategory,
          addType.value
        );

      }

      openModal('addModal');

    }
  );


// ======================================================
// CLOSE MODAL BUTTON
// ======================================================

document
  .querySelectorAll('[data-close]')
  .forEach(btn => {

    btn.addEventListener(
      'click',
      () => {

        closeModal(
          btn.dataset.close
        );

      }
    );

  });


// Click outside modal to close
document
  .querySelectorAll('.modal')
  .forEach(modal => {

    modal.addEventListener(
      'click',
      e => {

        if (e.target === modal) {

          closeModal(
            modal.id
          );

        }

      }
    );

  });


// ======================================================
// EDIT TRANSACTION
// ======================================================

document
  .querySelectorAll('.edit-btn')
  .forEach(btn => {

    btn.addEventListener(
      'click',
      () => {

        // Basic information
        document
          .getElementById('editId')
          .value =
          btn.dataset.id;


        document
          .getElementById('editDate')
          .value =
          btn.dataset.date;


        document
          .getElementById('editDescription')
          .value =
          btn.dataset.description;


        // IMPORTANT:
        // Set type first
        document
          .getElementById('editType')
          .value =
          btn.dataset.type;


        // Then generate category
        populateCategory(
          document.getElementById('editCategory'),
          btn.dataset.type,
          btn.dataset.category
        );


        document
          .getElementById('editAccount')
          .value =
          btn.dataset.account;


        document
          .getElementById('editAmount')
          .value =
          btn.dataset.amount;


        openModal('editModal');

      }
    );

  });


// ======================================================
// ESCAPE HTML
// ======================================================

function escapeHtml(value) {

  return String(value)

    .replaceAll('&', '&amp;')

    .replaceAll('<', '&lt;')

    .replaceAll('>', '&gt;')

    .replaceAll('"', '&quot;')

    .replaceAll("'", '&#039;');

}