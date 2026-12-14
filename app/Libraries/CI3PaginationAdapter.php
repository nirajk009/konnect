<?php

namespace App\Libraries;

#[ \AllowDynamicProperties ]
class CI3PaginationAdapter
{
    protected array $config = [];

    public function initialize(array $config = []): void
    {
        $this->config = array_merge($this->config, $config);
    }

    public function create_links(): string
    {
        $totalRows = (int)($this->config['total_rows'] ?? 0);
        $perPage   = (int)($this->config['per_page'] ?? 10);
        if ($perPage <= 0) {
            $perPage = 10;
        }
        if ($totalRows <= 0) {
            return '';
        }

        $totalPages = (int)ceil($totalRows / $perPage);
        if ($totalPages <= 1) {
            return '';
        }

        $curPage = 0;
        if (isset($this->config['cur_page'])) {
            $curPage = (int)$this->config['cur_page'];
        } elseif (isset($this->config['uri_segment'])) {
            $segmentIndex = (int)$this->config['uri_segment'];
            if (class_exists('\Config\Services')) {
                try {
                    $req = \Config\Services::request();
                    $uriSegments = $req->getUri()->getSegments();
                    if (isset($uriSegments[$segmentIndex - 1]) && is_numeric($uriSegments[$segmentIndex - 1])) {
                        $curPage = (int)$uriSegments[$segmentIndex - 1];
                    }
                } catch (\Throwable $e) {
                }
            }
        }

        $baseUrl = rtrim($this->config['base_url'] ?? site_url(), '/');

        $out = $this->config['full_tag_open'] ?? '<ul class="pagination">';

        // First link
        $firstLink = $this->config['first_link'] ?? false;
        if ($firstLink !== false && $firstLink !== '' && $curPage > 0) {
            $out .= ($this->config['first_tag_open'] ?? '<li class="paginate_button page-item">')
                 . '<a href="' . $baseUrl . '/0" class="page-link">' . $firstLink . '</a>'
                 . ($this->config['first_tag_close'] ?? '</li>');
        }

        // Prev link
        $previousLink = $this->config['prev_link'] ?? '&lt;';
        if ($curPage > 0 && $previousLink !== false && $previousLink !== '') {
            $prevOffset = max(0, $curPage - $perPage);
            $out .= ($this->config['prev_tag_open'] ?? '<li class="paginate_button page-item">')
                 . '<a href="' . $baseUrl . '/' . $prevOffset . '" class="page-link">' . $previousLink . '</a>'
                 . ($this->config['prev_tag_close'] ?? '</li>');
        }

        // Dotted pagination logic
        $currentPage = min($totalPages - 1, max(0, (int)floor($curPage / $perPage)));
        $numLinks = max(1, (int)($this->config['num_links'] ?? 2));
        
        $pages = array(0, $totalPages - 1);
        for ($i = max(0, $currentPage - $numLinks); $i <= min($totalPages - 1, $currentPage + $numLinks); $i++) {
            $pages[] = $i;
        }
        $pages = array_values(array_unique($pages));
        sort($pages);

        // Fill single-item gaps so we don't display "1 ... 3" when "1 2 3" is more concise
        $expandedPages = [];
        $lastP = null;
        foreach ($pages as $p) {
            if ($lastP !== null && $p === $lastP + 2) {
                $expandedPages[] = $lastP + 1;
            }
            $expandedPages[] = $p;
            $lastP = $p;
        }
        $pages = array_values(array_unique($expandedPages));
        sort($pages);

        $previousPage = null;
        foreach ($pages as $i) {
            if ($previousPage !== null && $i > $previousPage + 1) {
                $out .= '<li class="paginate_button page-item disabled"><span class="page-link">&hellip;</span></li>';
            }

            $offset = $i * $perPage;
            $pageNum = $i + 1;
            if ($offset == $curPage) {
                $out .= ($this->config['current_tag_open'] ?? '<li class="paginate_button page-item active"><a href="#" class="page-link">')
                     . $pageNum
                     . ($this->config['current_tag_close'] ?? '</a></li>');
            } else {
                $out .= ($this->config['num_tag_open'] ?? '<li class="paginate_button page-item">')
                     . '<a href="' . $baseUrl . '/' . $offset . '" class="page-link">' . $pageNum . '</a>'
                     . ($this->config['num_tag_close'] ?? '</li>');
            }
            $previousPage = $i;
        }

        // Next link
        $nextLink = $this->config['next_link'] ?? '&gt;';
        if (($curPage + $perPage) < $totalRows && $nextLink !== false && $nextLink !== '') {
            $nextOffset = $curPage + $perPage;
            $out .= ($this->config['next_tag_open'] ?? '<li class="paginate_button page-item">')
                 . '<a href="' . $baseUrl . '/' . $nextOffset . '" class="page-link">' . $nextLink . '</a>'
                 . ($this->config['next_tag_close'] ?? '</li>');
        }

        // Last link
        $lastLink = $this->config['last_link'] ?? false;
        if ($lastLink !== false && $lastLink !== '' && ($curPage + $perPage) < $totalRows) {
            $lastOffset = ($totalPages - 1) * $perPage;
            $out .= ($this->config['last_tag_open'] ?? '<li class="paginate_button page-item">')
                 . '<a href="' . $baseUrl . '/' . $lastOffset . '" class="page-link">' . $lastLink . '</a>'
                 . ($this->config['last_tag_close'] ?? '</li>');
        }

        $out .= $this->config['full_tag_close'] ?? '</ul>';
        return $out;
    }
}
