<?php

class Interview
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

    public function google_map_url(): string
    {
        return get_field('_interview_google_map_url', $this->post) ?? '';
    }

    public function zip_code(): string
    {
        return get_field('_interview_zip_code', $this->post) ?? '';
    }

    public function address(): string
    {
        return get_field('_interview_address', $this->post) ?? '';
    }

    public function tmp() {
        return get_field('_interview_is_visible_transportation');
    }
    public function is_visible_transportation(): bool
    {
        $values = get_field('_interview_is_visible_transportation', $this->post);
        return is_array($values) && in_array('表示する', $values);
    }

    public function transportation_guide(): string
    {
        return get_field('_interview_transportation_guide', $this->post) ?? '';
    }

    public function is_visible_vehicle(): bool
    {
        $values = get_field('_interview_is_visible_vehicle', $this->post);
        return is_array($values) && in_array('表示する', $values);
    }

    public function vehicle_guide(): string
    {
        return get_field('_interview_vehicle_guide', $this->post) ?? '';
    }

    public function areas()
    {
        return $this->post ? get_the_terms($this->post, 'tax_interview_area') : array();
    }

    public function modified(string $format = "Y.m.d"): string
    {
        return $this->post ? get_the_modified_date($format, $this->post) : '';
    }
}
