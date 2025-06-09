<?php

class Glossary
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

    public function url(): string
    {
        if ($this->post) {
            return sprintf("/article/glossary/%s", $this->post->post_name);
        } else {
            return '';
        }
    }

    public function thumbnail_url(): string
    {
        return $this->post ? (get_the_post_thumbnail_url($this->post) ?? '') : '';
    }

    public function title(): string
    {
        return $this->post ? $this->post->post_title : '';
    }

    public function rubi(): string
    {
        return get_field('_glossary_rubi', $this->post) ?? '';
    }

    public function english(): string
    {
        return get_field('_glossary_english', $this->post) ?? '';
    }

    public function content(): string
    {
        return $this->post ? apply_filters('the_content', get_post_field('post_content', $this->post->ID)) : '';
    }

    public function categories()
    {
        return $this->post ? get_the_terms($this->post, 'tax_glossary_category') : array();
    }

    public function tags() {
        return $this->post ? get_the_terms($this->post, 'tax_glossary_tag') : array();
    }

    public function modified(string $format = "Y.m.d"): string
    {
        return $this->post ? get_the_modified_date($format, $this->post) : '';
    }
}
