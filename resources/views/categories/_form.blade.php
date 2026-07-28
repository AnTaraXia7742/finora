@csrf

<div class="space-y-6">

    {{-- Category Name --}}
    <x-finora.input
        label="Category Name"
        name="name"
        :value="old('name', $category->name ?? '')"
        placeholder="Example: Salary"
    />

    {{-- Category Type --}}
    <x-finora.select
        label="Category Type"
        name="type"
    >

        <option value="">Choose Type</option>

        <option
            value="income"
            @selected(old('type', $category->type ?? '') == 'income')
        >
            Income
        </option>

        <option
            value="expense"
            @selected(old('type', $category->type ?? '') == 'expense')
        >
            Expense
        </option>

        <option
            value="saving"
            @selected(old('type', $category->type ?? '') == 'saving')
        >
            Saving
        </option>

    </x-finora.select>

    {{-- Icon --}}
    <x-finora.input
        label="Icon"
        name="icon"
        :value="old('icon', $category->icon ?? '')"
        placeholder="wallet"
    />

    {{-- Color --}}
    <x-finora.input
        label="Color"
        type="color"
        name="color"
        :value="old('color', $category->color ?? '#3B82F6')"
    />

    {{-- Description --}}
    <x-finora.textarea
        label="Description"
        name="description"
        rows="4"
    >{{ old('description', $category->description ?? '') }}</x-finora.textarea>

    {{-- Active --}}
    <x-finora.checkbox
        label="Active Category"
        name="is_active"
        @checked(old('is_active', $category->is_active ?? true))
    />

</div>