@if($categories->hasPages())

<div class="pt-6">

    {{ $categories->links() }}

</div>

@endif