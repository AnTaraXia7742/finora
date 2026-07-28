@push('scripts')

<script>

document.addEventListener('DOMContentLoaded', () => {

    /*
    |--------------------------------------------------------------------------
    | Upload Preview
    |--------------------------------------------------------------------------
    */

    const attachment = document.getElementById('attachment');
    const fileBox = document.getElementById('selectedFile');
    const fileName = document.getElementById('selectedFileName');

    if (attachment && fileBox && fileName) {

        attachment.addEventListener('change', function () {

            if (this.files.length > 0) {

                fileBox.classList.remove('hidden');
                fileName.textContent = this.files[0].name;

            } else {

                fileBox.classList.add('hidden');
                fileName.textContent = '';

            }

        });

    }

    /*
    |--------------------------------------------------------------------------
    | Live Amount Preview
    |--------------------------------------------------------------------------
    */

    const amountInput = document.getElementById('amount');
    const previewAmount = document.getElementById('amountPreview');

    if (amountInput && previewAmount) {

        amountInput.addEventListener('input', function () {

            const value = Number(this.value || 0);

            previewAmount.textContent =
                'Rp ' + value.toLocaleString('id-ID');

        });

    }

    /*
    |--------------------------------------------------------------------------
    | Transaction Type Preview
    |--------------------------------------------------------------------------
    */

    const typeInput = document.getElementById('type');
    const previewType = document.getElementById('previewType');
    const previewIcon = document.getElementById('previewIcon');

    if (typeInput && previewType && previewIcon) {

        function updatePreview(){

            switch(typeInput.value){

                case 'income':

                    previewType.textContent='Income';
                    previewIcon.textContent='💰';

                break;

                case 'expense':

                    previewType.textContent='Expense';
                    previewIcon.textContent='💸';

                break;

                case 'saving':

                    previewType.textContent='Saving';
                    previewIcon.textContent='🏦';

                break;

            }

        }

        updatePreview();

        typeInput.addEventListener('change', updatePreview);

    }

});

</script>

@endpush