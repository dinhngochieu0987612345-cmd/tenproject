<?php

namespace App;

class Wishlist
{
    public $items = null;
    public $totalQty = 0;

    public function __construct($oldWishlist) {
        if($oldWishlist){
            $this->items = $oldWishlist->items;
            $this->totalQty = $oldWishlist->totalQty;
        } else {
            $this->items = [];
        }
    }

    public function add($item, $id) {
        if($this->items){
            if(array_key_exists($id, $this->items)){
                return false; // Already in wishlist
            }
        }
        
        $this->items[$id] = ['item' => $item];
        $this->totalQty++;
        return true;
    }

    public function removeItem($id) {
        if (isset($this->items[$id])) {
            $this->totalQty--;
            unset($this->items[$id]);
        }
    }
}
