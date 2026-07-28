<div
    class="
        rounded-3xl
        bg-white
        p-6
        shadow-sm
    "
>

    <div class="mb-6">

        <h2 class="text-xl font-bold">

            Expense by Category

        </h2>

        <p class="text-sm text-slate-500">

            Distribution of your expenses

        </p>

    </div>

    <div class="h-80">

        <canvas id="categoryChart"></canvas>

    </div>

</div>

@push('scripts')

<script>

new Chart(

    document.getElementById('categoryChart'),

    {

        type:'doughnut',

        data:{

            labels:@json($categoryLabels),

            datasets:[{

                data:@json($categoryTotals),

                backgroundColor:[

                    '#6366F1',
                    '#06B6D4',
                    '#10B981',
                    '#F59E0B',
                    '#EF4444',
                    '#8B5CF6',
                    '#EC4899',
                    '#14B8A6'

                ]

            }]

        },

        options:{

            responsive:true,

            maintainAspectRatio:false,

            plugins:{

                legend:{

                    position:'bottom'

                }

            }

        }

    }

);

</script>

@endpush