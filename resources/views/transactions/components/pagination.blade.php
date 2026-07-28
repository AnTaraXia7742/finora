@if ($transactions->hasPages())

    <div
        class="
            mt-8
            flex
            justify-center
        ">

        {{ $transactions->links() }}

    </div>

@endif