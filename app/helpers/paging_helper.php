<?php
    function start_paging($rows)
    {
// instantiate paging class
        $objPaging = new Paging($rows, getOption('records_per_page'));
        return $objPaging->getRecords();
    }
    
    function close_paging($rows)
    {
// instantiate paging class
        $objPaging = new Paging($rows, getOption('records_per_page'));
        return $objPaging->getPaging();
    }