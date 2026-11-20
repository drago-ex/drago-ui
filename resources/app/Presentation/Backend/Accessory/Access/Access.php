<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Access;

use Drago\Permission\Privilege;
use Nette\Security\User;


/**
 * Whether the user may open a link of the menu or of a notification: the presenter and the action of its destination,
 * or `allow` ([resource, privilege, ...], any of the privileges) instead of them.
 */
final readonly class Access
{
	public function __construct(
		private User $user,
	) {
	}


	/** @param list<string>|null $allow */
	public function isAllowed(?Destination $destination, ?array $allow = null): bool
	{
		if ($allow !== null) {
			[$resource, $privilege] = $allow + [null, null];
			return $resource !== null && $privilege !== null
				&& Privilege::isAllowed($this->user, $resource, $privilege, ...array_slice($allow, 2));
		}

		return $destination !== null && Privilege::isAllowed($this->user, $destination->resource, $destination->action);
	}
}
