<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
 | Enable this helper by setting LOAD_PAGINATION_HELPER=true in .env
 |
 | Functions:
 |   make_pagination($total, $per_page, $base_url, $uri_seg, $overrides)
 |   page_offset($uri_seg)
 */

if (!function_exists('make_pagination'))
{
    /**
     * Generate Bootstrap-compatible pagination links using CI3's pagination library.
     *
     * Usage in controller:
     *   $total = $this->Post_model->count_all();
     *   $pager = make_pagination($total, 10, site_url('blog'));
     *   $data['posts']  = $this->Post_model->get_page($pager['offset'], 10);
     *   $data['links']  = $pager['links'];
     *   $data['page']   = $pager['page'];
     *
     * @param  int    $total      Total number of records
     * @param  int    $per_page   Records per page
     * @param  string $base_url   Base URL for page links (e.g. site_url('blog'))
     * @param  int    $uri_seg    URI segment holding the offset (default 3)
     * @param  array  $overrides  Any CI3 pagination config keys to override
     * @return array  {links: string, offset: int, page: int, total_pages: int}
     */
    function make_pagination($total, $per_page, $base_url, $uri_seg = 3, array $overrides = [])
    {
        $CI =& get_instance();
        $CI->load->library('pagination');

        $offset = (int) $CI->uri->segment($uri_seg, 0);

        $config = array_merge([
            'base_url'         => $base_url,
            'total_rows'       => (int) $total,
            'per_page'         => (int) $per_page,
            'uri_segment'      => $uri_seg,
            'use_page_numbers' => FALSE,
            'num_links'        => 5,

            // Bootstrap 5 markup
            'full_tag_open'    => '<nav aria-label="Page navigation"><ul class="pagination">',
            'full_tag_close'   => '</ul></nav>',

            'first_link'       => '&laquo;',
            'first_tag_open'   => '<li class="page-item">',
            'first_tag_close'  => '</li>',

            'last_link'        => '&raquo;',
            'last_tag_open'    => '<li class="page-item">',
            'last_tag_close'   => '</li>',

            'next_link'        => '&rsaquo;',
            'next_tag_open'    => '<li class="page-item">',
            'next_tag_close'   => '</li>',

            'prev_link'        => '&lsaquo;',
            'prev_tag_open'    => '<li class="page-item">',
            'prev_tag_close'   => '</li>',

            'cur_tag_open'     => '<li class="page-item active"><a class="page-link" href="#">',
            'cur_tag_close'    => '</a></li>',

            'num_tag_open'     => '<li class="page-item">',
            'num_tag_close'    => '</li>',

            'attributes'       => ['class' => 'page-link'],
        ], $overrides);

        $CI->pagination->initialize($config);

        return [
            'links'       => $CI->pagination->create_links(),
            'offset'      => $offset,
            'page'        => $per_page > 0 ? (int) floor($offset / $per_page) + 1 : 1,
            'total_pages' => $per_page > 0 ? (int) ceil($total / $per_page) : 1,
        ];
    }
}

if (!function_exists('page_offset'))
{
    /**
     * Get the current page offset from a URI segment.
     *
     * @param  int $uri_seg
     * @return int
     */
    function page_offset($uri_seg = 3)
    {
        $CI =& get_instance();
        return (int) $CI->uri->segment($uri_seg, 0);
    }
}
