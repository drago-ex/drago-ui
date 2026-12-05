<?php declare(strict_types=1);

namespace Drago\UI\Backend\Access;

use Drago\Permission\PrivilegeResolver;
use Nette\Security\User;


/**
 * Checks whether the user may open a link.
 */
final readonly class Access
{
	public function __construct(
		private User $user,
	) {
	}


	/** @param ?list<string> $allow [resource, privilege, ...] instead of the destination, any of the privileges */
	public function isAllowed(?Destination $destination, ?array $allow = null): bool
	{
		if ($allow !== null) {
			[$resource, $privilege] = $allow + [null, null];
			return $resource !== null && $privilege !== null
				&& PrivilegeResolver::isAllowed($this->user, $resource, $privilege, ...array_slice($allow, 2));
		}

		return $destination !== null && PrivilegeResolver::isAllowed($this->user, $destination->resource, $destination->privilege);
	}
}
