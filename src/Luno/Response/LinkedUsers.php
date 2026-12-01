<?php declare(strict_types=1);

namespace Luno\Response;

class LinkedUsers extends AbstractResponse
{
  /**
   * List of linked user accounts configured for multi-access
   */
  protected $users;
  
  /**
   * @return \Luno\Types\LinkedUser[]
   */
  public function getUsers(): array
  {
    if (!isset($this->users)) {
      return [];
    }
    return $this->users;
  }

  /**
   * @param \Luno\Types\LinkedUser[] $users
   */
  public function setUsers(array $users)
  {
    $this->users = $users;
  }
}

// vi: ft=php
