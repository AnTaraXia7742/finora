<div
    class="
        rounded-3xl
        border
        border-slate-200
        bg-white/80
        p-8
        shadow-sm
        backdrop-blur-xl
    "
>

    <div class="flex items-center justify-between">

        <div>

            <h2 class="text-2xl font-bold text-slate-800">

                Monthly Trend

            </h2>

            <p class="mt-1 text-sm text-slate-500">

                Income, Expense and Saving Overview

            </p>

        </div>

    </div>

<div
    class="
        mt-8
        h-[300px]
        sm:h-[360px]
        xl:h-[420px]
    "
>

    <canvas id="monthlyTrendChart"></canvas>

</div>

</div>

@push('scripts')

<script>

const monthlyCtx = document
    .getElementById('monthlyTrendChart');

if(monthlyCtx){

const ctx = monthlyCtx.getContext('2d');

const incomeGradient = ctx.createLinearGradient(0,0,0,350);

incomeGradient.addColorStop(0,'rgba(34,197,94,.35)');
incomeGradient.addColorStop(1,'rgba(34,197,94,0)');

const expenseGradient = ctx.createLinearGradient(0,0,0,350);

expenseGradient.addColorStop(0,'rgba(239,68,68,.35)');
expenseGradient.addColorStop(1,'rgba(239,68,68,0)');

const savingGradient = ctx.createLinearGradient(0,0,0,350);

savingGradient.addColorStop(0,'rgba(59,130,246,.35)');
savingGradient.addColorStop(1,'rgba(59,130,246,0)');

new Chart(monthlyCtx,{

type:'line',

data:{

labels:@json($months),

datasets:[

{

label:'Income',

data:@json($incomeChart),

borderColor:'#22c55e',

backgroundColor:incomeGradient,

fill:true,

tension:.4

},

{

label:'Expense',

data:@json($expenseChart),

borderColor:'#ef4444',

backgroundColor:expenseGradient,

fill:true,

tension:.4

},

{

label:'Saving',

data:@json($savingChart),

borderColor:'#3b82f6',

backgroundColor:savingGradient,

fill:true,

tension:.4

}

]

},

options:{

responsive:true,

maintainAspectRatio:false,

interaction:{
    mode:'index',
    intersect:false
},

plugins:{

legend:{
    position:'bottom',
    labels:{
        usePointStyle:true,
        pointStyle:'circle',
        padding:20,
        font:{
            size:13,
            weight:'600'
        }
    }
},

tooltip:{
    backgroundColor:'#0f172a',
    titleColor:'#fff',
    bodyColor:'#fff',
    padding:12,
    displayColors:true,
    callbacks:{
        label:function(context){

            return ' Rp ' +
            Number(context.raw).toLocaleString('id-ID');

        }
    }
}

},

scales:{

x:{

grid:{
    display:false
}

},

y:{

beginAtZero:true,

ticks:{

callback:function(value){

return 'Rp ' +
Number(value).toLocaleString('id-ID');

}

},

grid:{

color:'rgba(148,163,184,.15)'

}

}

},

elements:{

line:{

borderWidth:3

},

point:{

radius:4,

hoverRadius:7

}

}

}

});

}

</script>

@endpush