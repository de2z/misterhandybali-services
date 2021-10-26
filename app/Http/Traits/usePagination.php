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

}