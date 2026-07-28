<div class="grid gap-6 md:grid-cols-2 xl:grid-cols-4">
@include('dashboard.components.card', [

'title' => 'Total Income',

'amount' => $income,

'gradient' => 'from-green-500/10 to-emerald-400/5',

'iconBackground' => 'bg-green-100',

'icon' => '

<svg xmlns="http://www.w3.org/2000/svg"
class="h-7 w-7 text-green-600"
fill="none"
viewBox="0 0 24 24"
stroke="currentColor">

<path stroke-linecap="round"
stroke-linejoin="round"
stroke-width="2"

d="M5 12l5-5m0 0l5 5m-5-5v12"/>

</svg>

'

])

@include('dashboard.components.card', [

'title' => 'Total Expense',

'amount' => $expense,

'gradient' => 'from-red-500/10 to-pink-500/5',

'iconBackground' => 'bg-red-100',

'icon' => '

<svg xmlns="http://www.w3.org/2000/svg"

class="h-7 w-7 text-red-600"

fill="none"

viewBox="0 0 24 24"

stroke="currentColor">

<path

stroke-linecap="round"

stroke-linejoin="round"

stroke-width="2"

d="M19 12H5"/>

</svg>

'

])

@include('dashboard.components.card', [

'title' => 'Total Saving',

'amount' => $saving,

'gradient' => 'from-blue-500/10 to-cyan-400/5',

'iconBackground' => 'bg-blue-100',

'icon' => '

<svg xmlns="http://www.w3.org/2000/svg"

class="h-7 w-7 text-blue-600"

fill="none"

viewBox="0 0 24 24"

stroke="currentColor">

<path

stroke-linecap="round"

stroke-linejoin="round"

stroke-width="2"

d="M12 6v12m6-6H6"/>

</svg>

'

])

@include('dashboard.components.card', [

'title' => 'Current Balance',

'amount' => $balance,

'gradient' => 'from-indigo-500/10 to-violet-500/5',

'iconBackground' => 'bg-indigo-100',

'icon' => '

<svg xmlns="http://www.w3.org/2000/svg"

class="h-7 w-7 text-indigo-600"

fill="none"

viewBox="0 0 24 24"

stroke="currentColor">

<path

stroke-linecap="round"

stroke-linejoin="round"

stroke-width="2"

d="M17 9V7a5 5 0 00-10 0v2m-2 0h14v10H5V9z"/>

</svg>

'

])
</div>