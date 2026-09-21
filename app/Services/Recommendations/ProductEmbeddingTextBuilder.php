<?php

namespace App\Services\Recommendations;

use App\Models\Product;
use Illuminate\Support\Collection;

class ProductEmbeddingTextBuilder
{
    /**
     * Build the content-only representation used for product embeddings.
     *
     * Identifiers, pricing, operational state, and publisher financial/contact
     * fields are deliberately not included because they do not describe taste.
     */
    public function build(Product $product): string
    {
        $product->loadMissing([
            'publisher.fields',
            'categories',
            'tags',
            'creators',
            'courses.episodes',
        ]);

        $parts = [];
        $this->add($parts, 'Title', $product->title);
        $this->add($parts, 'Description', $product->description);
        $this->add($parts, 'Type', $product->type);
        $this->add($parts, 'Book format', $product->book_format);

        $this->addCollection($parts, 'Categories', $product->categories, ['name', 'slug']);
        $this->addCollection($parts, 'Tags', $product->tags, ['name', 'meta_name']);

        foreach ($product->creators as $creator) {
            $creatorParts = [];
            $this->add($creatorParts, 'Name', $creator->name);
            $this->add($creatorParts, 'Skill', $creator->skill);
            $this->add($creatorParts, 'Field of study', $creator->field_of_study);
            $this->add($creatorParts, 'Academic rank', $creator->academic_rank);
            $this->add($creatorParts, 'Teaching university', $creator->teaching_university);
            if ($creatorParts) {
                $parts[] = 'Creator: ' . implode('; ', $creatorParts);
            }
        }

        if ($product->publisher) {
            $publisherParts = [];
            $this->add($publisherParts, 'Name', $product->publisher->name);
            $this->add($publisherParts, 'Meta name', $product->publisher->meta_name);
            $this->addCollection($publisherParts, 'Fields', $product->publisher->fields, ['name', 'meta_name']);
            if ($publisherParts) {
                $parts[] = 'Publisher: ' . implode('; ', $publisherParts);
            }
        }

        foreach ($product->courses as $course) {
            $courseParts = [];
            $this->add($courseParts, 'Title', $course->title);
            $this->add($courseParts, 'Description', $course->description);
            foreach ($course->episodes as $episode) {
                $episodeParts = [];
                $this->add($episodeParts, 'Title', $episode->title);
                $this->add($episodeParts, 'Description', $episode->description);
                if ($episodeParts) {
                    $courseParts[] = 'Episode: ' . implode('; ', $episodeParts);
                }
            }
            if ($courseParts) {
                $parts[] = 'Course: ' . implode('; ', $courseParts);
            }
        }

        return implode("\n", $parts);
    }

    /**
     * The embedding API's prompt token count is preferred. This is a safe
     * fallback for compatible providers that omit usage information.
     */
    public function estimateTokenCount(string $text): int
    {
        preg_match_all('/\S+/u', trim($text), $matches);
        return max(1, count($matches[0]));
    }

    /**
     * @param array<int, string> $parts
     * @param mixed $value
     */
    private function add(array &$parts, string $label, $value): void
    {
        if ($value === null || is_array($value)) {
            return;
        }

        $value = trim((string) $value);
        if ($value !== '') {
            $parts[] = $label . ': ' . $value;
        }
    }

    /**
     * @param array<int, string> $parts
     * @param Collection $items
     * @param array<int, string> $attributes
     */
    private function addCollection(array &$parts, string $label, Collection $items, array $attributes): void
    {
        $values = [];
        foreach ($items as $item) {
            foreach ($attributes as $attribute) {
                if (!empty($item->{$attribute})) {
                    $values[] = trim((string) $item->{$attribute});
                    break;
                }
            }
        }

        $values = array_values(array_unique(array_filter($values)));
        if ($values) {
            $parts[] = $label . ': ' . implode(', ', $values);
        }
    }
}