<div id="tag-roll-wrapper">
    <div class="tag-row mb-3" data-index="0">
        <select class="form-control tag-select mb-2" name="tags[]">
            <option value="">-- Pilih Tag --</option>
            @foreach($tags as $tag)
                <option value="{{ $tag->id }}">{{ $tag->name }}</option>
            @endforeach
        </select>

        <div class="images-wrapper mb-2">
            <!-- Gambar & Roll akan muncul di sini -->
        </div>

        <button type="button" class="btn btn-sm btn-primary add-image">Tambah Gambar</button>
        <button type="button" class="btn btn-sm btn-success add-tag">Tambah Tag</button>
    </div>
</div>

<template id="image-template">
    <div class="image-row mb-2">
        <input type="file" class="form-control image-input mb-1" name="">
        <div class="rolls-wrapper mt-1"></div>
        <button type="button" class="btn btn-sm btn-secondary add-roll">Tambah Roll</button>
    </div>
</template>

<template id="roll-template">
    <div class="roll-row mb-1">
        <input type="text" placeholder="Roll Ke" name="" class="form-control d-inline-block w-25 me-1 roll-ke">
        <input type="number" placeholder="Qty" name="" class="form-control d-inline-block w-25 roll-qty">
        <button type="button" class="btn btn-sm btn-danger remove-roll">X</button>
    </div>
</template>

<script>
document.addEventListener('DOMContentLoaded', function(){

    function updateNames(){
        document.querySelectorAll('.tag-row').forEach((tagRow, tagIndex)=>{
            // Update name for tags[]
            tagRow.querySelector('.tag-select').setAttribute('name','tags['+tagIndex+']');

            tagRow.querySelectorAll('.image-row').forEach((imgRow, imgIndex)=>{
                imgRow.querySelector('.image-input').setAttribute('name','images['+tagIndex+']['+imgIndex+']');
                imgRow.querySelectorAll('.roll-row').forEach((rollRow, rollIndex)=>{
                    rollRow.querySelector('.roll-ke').setAttribute('name','rolls['+tagIndex+']['+imgIndex+']['+rollIndex+'][roll_ke]');
                    rollRow.querySelector('.roll-qty').setAttribute('name','rolls['+tagIndex+']['+imgIndex+']['+rollIndex+'][qty]');
                });
            });
        });
    }

    function addRoll(imgRow){
        const template = document.querySelector('#roll-template');
        const clone = template.content.cloneNode(true);
        clone.querySelector('.remove-roll').addEventListener('click', e=>{
            e.target.closest('.roll-row').remove();
            updateNames();
        });
        imgRow.querySelector('.rolls-wrapper').appendChild(clone);
        updateNames();
    }

    function addImage(tagRow){
        const template = document.querySelector('#image-template');
        const clone = template.content.cloneNode(true);
        const imgRow = clone.querySelector('.image-row');

        // tombol tambah roll
        imgRow.querySelector('.add-roll').addEventListener('click', ()=>{
            addRoll(imgRow);
        });

        tagRow.querySelector('.images-wrapper').appendChild(imgRow);
        updateNames();
    }

    // Tambah gambar pertama untuk tag pertama
    document.querySelectorAll('.tag-row').forEach(tagRow=>{
        addImage(tagRow);
        tagRow.querySelector('.add-image').addEventListener('click', ()=>addImage(tagRow));
    });

    // Tambah tag baru
    document.querySelector('#tag-roll-wrapper').addEventListener('click', e=>{
        if(e.target.classList.contains('add-tag')){
            const wrapper = document.querySelector('#tag-roll-wrapper');
            const newTag = wrapper.querySelector('.tag-row').cloneNode(true);
            newTag.querySelector('.images-wrapper').innerHTML = '';
            wrapper.appendChild(newTag);

            addImage(newTag);

            // tombol add image di tag baru
            newTag.querySelector('.add-image').addEventListener('click', ()=>addImage(newTag));
        }
        updateNames();
    });
});
</script>
