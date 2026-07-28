@push('scripts')

<script>

document.addEventListener('DOMContentLoaded',()=>{

const name=document.getElementById('name');

const type=document.getElementById('type');

const color=document.getElementById('color');

const previewName=document.getElementById('previewName');

const previewType=document.getElementById('previewType');

const previewColor=document.getElementById('previewColor');

const previewCard=document.getElementById('previewCard');

const previewIcon=document.getElementById('previewIcon');

if(name){

name.addEventListener('input',()=>{

previewName.textContent=name.value || 'Category Name';

});

}

if(type){

type.addEventListener('change',()=>{

previewType.textContent=
type.options[type.selectedIndex].text;

switch(type.value){

case 'income':

previewIcon.textContent='💰';

break;

case 'expense':

previewIcon.textContent='💸';

break;

case 'saving':

previewIcon.textContent='🏦';

break;

}

});

}

if(color){

color.addEventListener('input',()=>{

previewColor.textContent=color.value;

previewCard.style.background=color.value;

});

}

});

</script>

@endpush