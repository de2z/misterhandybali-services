<?php

namespace App\Http\Traits;

trait usePagination {
  
  private $_pagination = false;

  public function usingpagination() {
    $this->_pagination = true;
    return $this;
  }

  public function checkpagination() {
    return $this->_pagination;
  }

  public function pagination( $pagination ) {
    return [
      'nextUrl'   => $pagination->nextPageUrl(),
      'prevUrl'   => $pagination->previousPageUrl(),
      'current'   => $pagination->currentPage(),
      'total'     => $pagination->total(),
      'lastPage'  => $pagination->lastPage(),
      'hasPage'   => $pagination->hasPages(),
    ];
  }

}