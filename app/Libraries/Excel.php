<?php

namespace App\Libraries;

#[ \AllowDynamicProperties ]
class Excel
{
    protected $title = '';
    protected $headers = [];
    protected $data = [];

    public function __construct()
    {
    }

    public function setTitle($title)
    {
        $this->title = $title;
    }

    public function setHeaders(array $headers)
    {
        $this->headers = $headers;
    }

    public function addRow(array $row)
    {
        $this->data[] = $row;
    }

    public function exportCsv($fileName = 'export.csv')
    {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=' . $fileName);
        $output = fopen('php://output', 'w');

        if (!empty($this->headers)) {
            fputcsv($output, $this->headers);
        }
        foreach ($this->data as $row) {
            fputcsv($output, $row);
        }
        fclose($output);
        exit();
    }
}
