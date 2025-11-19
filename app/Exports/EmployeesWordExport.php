<?php

namespace App\Exports;

use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;

class EmployeesWordExport
{
    protected $data;

    public function __construct(array $data){
        $this->data = $data;
    }

    /**
    * Export data to a Word document and return the file path
    *
    * @return string
    */
    public function export()
    {
        $phpWord = new PhpWord();
        $section = $phpWord->addSection();
        $table = $section->addTable();

        // Add table headers
        $table->addRow();
        foreach ($this->data['headers'] as $header) {
            $table->addCell()->addText($header);
        }

        // Add table rows
        foreach ($this->data['rows'] as $row) {
            $table->addRow();
            foreach ($row as $cell) {
                $table->addCell()->addText($cell);
            }
        }

        $fileName = 'data.docx';
        $filePath = storage_path('app/' . $fileName);

        $writer = IOFactory::createWriter($phpWord, 'Word2007');
        $writer->save($filePath);

        return $filePath;
    }
}
