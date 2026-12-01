<?php declare(strict_types=1);

namespace Luno\Request;

class LinkedUsers extends AbstractRequest
{
  /**
   * Limit to this many users.
   */
  protected $limit;

  /**
   * Page through records
   */
  protected $offset;
  
  /**
   * @return int
   */
  public function getLimit(): int
  {
    if (!isset($this->limit)) {
      return 0;
    }
    return $this->limit;
  }

  /**
   * @param int $limit
   */
  public function setLimit(int $limit)
  {
    $this->limit = $limit;
  }

  /**
   * @return int
   */
  public function getOffset(): int
  {
    if (!isset($this->offset)) {
      return 0;
    }
    return $this->offset;
  }

  /**
   * @param int $offset
   */
  public function setOffset(int $offset)
  {
    $this->offset = $offset;
  }
}

// vi: ft=php
