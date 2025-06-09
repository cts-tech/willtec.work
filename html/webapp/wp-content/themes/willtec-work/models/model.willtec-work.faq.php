<?php

class Faq
{
    private ?WP_Post $post;

    public function __construct(?WP_Post $post)
    {
        $this->post = $post;
    }

    public function ID(): int
    {
        return $this->post ? $this->post->ID : -1;
    }

    public function title(): string
    {
        return $this->post ? $this->post->post_title : '';
    }

    public function content(): string
    {
        return $this->post ? apply_filters('the_content', get_post_field('post_content', $this->post->ID)) : '';
    }

    public function category(): string
    {
        $terms = get_the_terms($this->post, 'tax_faq_category');
        if (is_array($terms) && 0 < count($terms)) {
            return $terms[0]->name;
        }
        return '';
    }

    public function modified(string $format = "Y.m.d"): string
    {
        return $this->post ? get_the_modified_date($format, $this->post) : '';
    }
}
