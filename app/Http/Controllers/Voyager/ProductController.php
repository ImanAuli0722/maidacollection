<?php
namespace App\Http\Controllers\Voyager;

use TCG\Voyager\Http\Controllers\VoyagerBaseController;
use Illuminate\Http\Request;
use App\ProductTag;
use App\ProductTagRoll;

class ProductController extends VoyagerBaseController
{
    public function update(Request $request, $id)
    {
        $response = parent::update($request, $id);

        $this->saveProductTags($request, $id);

        return redirect('/admin/products')->with([
            'message'    => __('voyager.generic.successfully_updated'),
            'alert-type' => 'success',
        ]);
    }

    protected function saveProductTags(Request $request, $productId)
    {
        if(!$productId) return;

        // Hapus dulu product_tag lama
        $existingTags = ProductTag::where('product_id', $productId)->get();
        foreach($existingTags as $tag){
            $tag->rolls()->delete();
            $tag->delete();
        }

      $tags = $request->input('tags', []);
$images = $request->file('images', []); // <-- gunakan file(), bukan input()
$rolls = $request->input('rolls', []);

foreach($tags as $tagIndex => $tagId){
    if(isset($images[$tagIndex])){
        foreach($images[$tagIndex] as $uploadedFile){
            if($uploadedFile instanceof \Illuminate\Http\UploadedFile && $uploadedFile->isValid()){
                $path = $uploadedFile->store('product_tags', 'public');

                $productTag = ProductTag::create([
                    'product_id' => $productId,
                    'tag_id' => $tagId,
                    'image' => $path
                ]);

                if(isset($rolls[$tagIndex][$uploadedFile->getClientOriginalName()])){
                    foreach($rolls[$tagIndex][$uploadedFile->getClientOriginalName()] as $rollData){
                        if(!empty($rollData['roll_ke']) && !empty($rollData['qty'])){
                            $productTag->rolls()->create([
                                'roll_ke' => $rollData['roll_ke'],
                                'qty' => $rollData['qty']
                            ]);
                        }
                    }
                }
            }
        }
    } else {
        // Tidak ada file → tetap simpan Tag tanpa gambar
        $productTag = ProductTag::create([
            'product_id' => $productId,
            'tag_id' => $tagId,
            'image' => null
        ]);

        if(isset($rolls[$tagIndex][0])){
            foreach($rolls[$tagIndex][0] as $rollData){
                if(!empty($rollData['roll_ke']) && !empty($rollData['qty'])){
                    $productTag->rolls()->create([
                        'roll_ke' => $rollData['roll_ke'],
                        'qty' => $rollData['qty']
                    ]);
                }
            }
        }
    }
}
    }
}
