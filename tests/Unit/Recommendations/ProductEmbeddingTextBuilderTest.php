<?php

namespace Tests\Unit\Recommendations;

use App\Models\Category;
use App\Models\Creator;
use App\Models\Field;
use App\Models\Product;
use App\Models\Publisher;
use App\Models\Tag;
use App\Services\Recommendations\ProductEmbeddingTextBuilder;
use PHPUnit\Framework\TestCase;

class ProductEmbeddingTextBuilderTest extends TestCase
{
    public function test_it_includes_content_and_publisher_identity_but_not_identifiers_or_financial_data(): void
    {
        $publisher = new Publisher([
            'name' => 'Content House',
            'meta_name' => 'content-house',
            'address' => 'Private address',
            'economy_code' => 'Private financial code',
        ]);
        $publisher->setRelation('fields', collect([
            new Field(['name' => 'Literature', 'meta_name' => 'literature']),
        ]));

        $product = new Product([
            'title' => 'The Long Journey',
            'description' => 'A literary journey through memory.',
            'type' => 'book',
            'book_format' => 'electronic',
            'isbn' => '9780000000000',
            'price' => 999,
        ]);
        $product->setRelation('publisher', $publisher);
        $product->setRelation('categories', collect([new Category(['name' => 'Novel'])]));
        $product->setRelation('tags', collect([new Tag(['name' => 'Memory'])]));
        $product->setRelation('creators', collect([
            new Creator([
                'name' => 'Jane Writer',
                'skill' => 'Author',
                'field_of_study' => 'Literature',
            ]),
        ]));
        $product->setRelation('courses', collect());

        $text = (new ProductEmbeddingTextBuilder())->build($product);

        $this->assertStringContainsString('Title: The Long Journey', $text);
        $this->assertStringContainsString('Description: A literary journey through memory.', $text);
        $this->assertStringContainsString('Categories: Novel', $text);
        $this->assertStringContainsString('Tags: Memory', $text);
        $this->assertStringContainsString('Creator: Name: Jane Writer; Skill: Author; Field of study: Literature', $text);
        $this->assertStringContainsString('Publisher: Name: Content House; Meta name: content-house; Fields: Literature', $text);
        $this->assertStringNotContainsString('9780000000000', $text);
        $this->assertStringNotContainsString('999', $text);
        $this->assertStringNotContainsString('Private address', $text);
        $this->assertStringNotContainsString('Private financial code', $text);
    }
}