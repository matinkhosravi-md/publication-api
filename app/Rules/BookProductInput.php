<?php

namespace App\Rules;

use App\Models\Product;

trait BookProductInput
{
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $existing = $this->input('product_id') ? Product::find($this->input('product_id')) : null;
            $type = $this->input('type', $existing->type ?? null);
            $format = $this->input('book_format', $existing->book_format ?? (in_array($type, ['book', 'e-book']) ? 'electronic' : null));
            $parentId = $this->input('parent_id', $existing->parent_id ?? null);
            if (!$this->exists('book_format') && !$existing && $type === 'book' && $parentId !== null) {
                $format = 'physical';
            }
            if ($format === null && in_array($type, ['book', 'e-book'])) {
                $format = $type === 'book' && $parentId !== null ? 'physical' : 'electronic';
            }
            if ($format !== null && !in_array($type, ['book', 'e-book'])) {
                $validator->errors()->add('book_format', 'Book format requires a book product.');
            }
            if ($format === 'physical' && $type !== 'book') {
                $validator->errors()->add('book_format', 'Physical editions must use type book.');
            }
            if ($parentId !== null) {
                $parent = Product::find($parentId);
                if ($format !== 'physical' || !$parent || $parent->book_format !== 'electronic' || (string)$parentId === (string)$this->input('product_id')) {
                    $validator->errors()->add('parent_id', 'Select a different electronic book, or leave the relation empty.');
                }
            }
            if ($existing && ($format !== 'electronic' || !in_array($type, ['book', 'e-book'])) && $existing->children()->exists()) {
                $validator->errors()->add('book_format', 'Unlink physical editions before changing this electronic book format.');
            }
        });
    }
}
