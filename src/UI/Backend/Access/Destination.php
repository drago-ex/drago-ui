<?php declare(strict_types=1);

namespace Drago\UI\Backend\Access;


/**
 * Presenter destination split into the ACL resource and privilege: Backend:Blog:edit is Backend:Blog and edit,
 * the page Backend:Blog:default is Backend:Blog and default.
 */
final readonly class Destination
{
	/** absolute destination (:Backend:Blog:edit) */
	public string $link;
	public string $resource;

	/** action of the page, also its privilege */
	public string $action;


	public function __construct(string $destination)
	{
		$destination = ltrim($destination, ':');
		$pos = (int) strrpos($destination, ':');
		$this->resource = substr($destination, 0, $pos);
		$this->action = substr($destination, $pos + 1) ?: 'default';
		$this->link = ':' . $this->resource . ':' . $this->action;
	}


	/** Returns the pattern of isLinkCurrent() matching every action of the presenter. */
	public function getPresenterPattern(): string
	{
		return ':' . $this->resource . ':*';
	}
}
