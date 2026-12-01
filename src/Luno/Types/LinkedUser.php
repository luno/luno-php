<?php declare(strict_types=1);

namespace Luno\Types;

class LinkedUser
{
  /**
   * Time of the linked user provided permission (Unix milliseconds)
   */
  protected $created_at;

  /**
   * A reference to the linked user.
   */
  protected $label;

  /**
   * Permissions A list of permissions granted to the API client over the linked user.
   * These permissions are enforced when acting on behalf of the linked user.
   */
  protected $permissions;

  /**
   * The user ID the API client can act on behalf of
   */
  protected $user_id;
  
  /**
   * @return int
   */
  public function getCreatedAt(): int
  {
    if (!isset($this->created_at)) {
      return 0;
    }
    return $this->created_at;
  }

  /**
   * @param int $createdAt
   */
  public function setCreatedAt(int $createdAt)
  {
    $this->created_at = $createdAt;
  }

  /**
   * @return string
   */
  public function getLabel(): string
  {
    if (!isset($this->label)) {
      return "";
    }
    return $this->label;
  }

  /**
   * @param string $label
   */
  public function setLabel(string $label)
  {
    $this->label = $label;
  }

  /**
   * @return \Luno\Types\string[]
   */
  public function getPermissions(): array
  {
    if (!isset($this->permissions)) {
      return [];
    }
    return $this->permissions;
  }

  /**
   * @param \Luno\Types\string[] $permissions
   */
  public function setPermissions(array $permissions)
  {
    $this->permissions = $permissions;
  }

  /**
   * @return string
   */
  public function getUserId(): string
  {
    if (!isset($this->user_id)) {
      return "";
    }
    return $this->user_id;
  }

  /**
   * @param string $userId
   */
  public function setUserId(string $userId)
  {
    $this->user_id = $userId;
  }

}

// vi: ft=php
