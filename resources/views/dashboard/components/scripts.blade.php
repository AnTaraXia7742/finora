<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function () {

const monthlyData = @json($monthlyData);

const expenseCategory = @json($expenseByCategory);

const monthLabels = [
    'Jan','Feb','Mar','Apr','May','Jun',
    'Jul','Aug','Sep','Oct','Nov','Dec'
];

const income = Array(12).fill(0);

const expense = Array(12).fill(0);

const saving = Array(12).fill(0);

monthlyData.forEach(item => {

    income[item.month - 1] = Number(item.income);

    expense[item.month - 1] = Number(item.expense);

});

const analyticsData = {

    income: {

        labels: monthLabels,

        datasets: [

            {

                label: 'Income',

                data: income

            }

        ]

    },

    expense: {

        labels: monthLabels,

        datasets: [

            {

                label: 'Expense',

                data: expense

            }

        ]

    },

    saving: {

        labels: monthLabels,

        datasets: [

            {

                label: 'Saving',

                data: saving

            }

        ]

    },

    cashflow: {

        labels: monthLabels,

        datasets: [

            {

                label: 'Cash Flow',

                data: income.map(

                    (v,index)=>v-expense[index]

                )

            }

        ]

    }

};

const ctx = document.getElementById('analyticsChart');


const chart = new Chart(ctx, {

    type: 'bar',

    data: analyticsData.income,

    options: {

        responsive: true,

        maintainAspectRatio: false,

        animation: {

            duration: 700

        }

    }

});

function loadChart(name){

    chart.data = analyticsData[name];

    chart.update();

}

document

.querySelectorAll('.analytics-tab')

.forEach(tab=>{

    tab.addEventListener('click',function(){

        document

        .querySelectorAll('.analytics-tab')

        .forEach(

            b=>b.classList.remove('active')

        );

        this.classList.add('active');

        loadChart(

            this.dataset.chart

        );

    });

});

});

</script>