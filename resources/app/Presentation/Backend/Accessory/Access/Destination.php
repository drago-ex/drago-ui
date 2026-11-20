<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Access;


/**
 * A presenter destination split into its ACL resource and privilege, the way drago-ex/permission checks a page:
 * `Backend:Blog:categories` is the resource `Backend:Blog` and the privilege `categories`; an empty action
 * (`Backend:Blog:`) is `default`. The leading colon is optional, the destination is always absolute.
 */
final readonly class Destination
{
	/** the absolute destination for n:href (`:Backend:Blog:categories`) */
	public string $link;
	public string $resource;
	public string $action;


	public function __construct(string $destination)
	{
		$destination = ltrim($destination, ':');
		$pos = (int) strrpos($destination, ':');
		$this->resource = substr($destination, 0, $pos);
		$this->action = substr($destination, $pos + 1) ?: 'default';
		$this->link = ':' . $this->resource . ':' . $this->action;
	}


	/** The pattern of isLinkCurrent() for the whole presenter, so a page stays marked on its other actions. */
	public function getPresenterPattern(): string
	{
		return ':' . $this->resource . ':*';
	}
}
