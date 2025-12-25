<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Category extends Model
{
    protected $guarded = [];
    protected $table = 'categories';

    public $timestamps = true;

    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $hidden = ['created_at', 'updated_at', 'deleted_at'];

    protected $appends = ['active','selected', 'main_category', 'slug', 'main_category_slug', 'hierarchy'];

    public function getActiveAttribute()
    {
        return $this->getAttributeValue('deleted_at') == null ? true : false;
    }

    public function getSelectedAttribute(){
        return false;
    }

    public function getSlugAttribute(){
        return Str::slug($this->getAttributeValue('name'));
    }

    public function getMainCategorySlugAttribute(){
        if(is_null($this->getAttributeValue('parent_id'))){
            return Str::slug($this->getAttributeValue('name'));
        }else{
            $category = Category::withTrashed()
                ->where('id', $this->getAttributeValue('parent_id'))->first();
            return Str::slug($category->name);
        }
    }

    public function advertisements(){
        return $this->hasMany(Advertisement::class,'category_id','id');
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function parent() {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    public function getAllChildren ()
    {
        $categories = new Collection();

        foreach ($this->children as $item) {
            $categories->push($item);
            $categories = $categories->merge($item->getAllChildren());
        }

        return $categories;
    }

    // recursive, loads all descendants
    public function categories()
    {
        return $this->children()->with('categories')->select('id','parent_id','name as value');
    }

    public function getHierarchyAttribute(){
        $result = [];
        $category_id = $this->getAttributeValue('id');
        do{
            $continue = true;
            $category = Category::withTrashed()
                ->where('id', $category_id)
                ->first();

            $result[] = array('id'=> $category->id, 'name'=>$category->name, 'slug' => Str::slug($category->name));
            if(is_null($category->parent_id)){
                $continue = false;
            }else{
                $category_id = $category->parent_id;
            }
        }while($continue);

        $finalResult = [];
        foreach (array_reverse($result) as $item){
            $finalResult[] = $item;
        }

        return $finalResult;
    }

    public function getMainCategoryAttribute(){
        if(is_null($this->getAttributeValue('parent_id'))){
            return $this->getAttributeValue('name');
        }else{
            $category = Category::withTrashed()
                ->where('id', $this->getAttributeValue('parent_id'))->first();
            return $category->name;
        }
    }
}
