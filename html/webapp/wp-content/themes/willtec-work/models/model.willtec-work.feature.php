<?php

class Feature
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
            $custom_url = get_field('_feature_url', $this->post);

            if (empty($custom_url)) {
                return sprintf("/feature/%s", $this->post->post_name);
            }
            return $custom_url;
        }
        else {
            return '';
        }
    }

    public function is_target_blank(): bool
    {
        $target_values = get_field('_feature_target', $this->post);
        return is_array($target_values) && in_array('blank', $target_values);
    }

    public function thumbnail_url(): string
    {
        return $this->post ? (get_the_post_thumbnail_url($this->post) ?? '') : '';
    }

    /**
     * サムネイルの ALT 属性用文字列を返します
     * 
     * @return string thumbnail alt text
     */
    public function thumbnail_alt(): string
    {
        if (!isset($this->post)) {
            return '';
        }

        $img_id = get_post_thumbnail_id($this->post);
        if (!is_numeric($img_id)) {
            return '';
        }

        $alt = get_post_meta($img_id, '_wp_attachment_image_alt', true);

        return esc_attr($alt);
    }

    public function title(): string
    {
        return $this->post ? $this->post->post_title : '';
    }

    public function excerpt(): string
    {
        return $this->post ? $this->post->post_excerpt : '';
    }

    public function content(): string
    {
        return $this->post ? apply_filters('the_content', get_post_field('post_content', $this->post->ID)) : '';
    }
}
