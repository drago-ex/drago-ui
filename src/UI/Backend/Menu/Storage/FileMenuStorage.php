<?php declare(strict_types=1);

namespace Drago\UI\Backend\Menu\Storage;

use Nette\IOException;
use Nette\Utils\FileSystem;
use Nette\Utils\Helpers;
use Nette\Utils\JsonException;
use Random\RandomException;


/**
 * Stores the order in a JSON file, written atomically.
 */
final readonly class FileMenuStorage implements MenuStorage
{
	public function __construct(
		private string $file,
	) {
	}


	/**
	 * @throws MenuOrderException
	 * @throws IOException
	 */
	public function load(): ?MenuOrder
	{
		if (!is_file($this->file)) {
			return null;
		}

		return MenuOrder::fromJson(FileSystem::read($this->file));
	}


	/**
	 * @throws RandomException
	 * @throws IOException
	 * @throws JsonException
	 */
	public function save(MenuOrder $order): void
	{
		$temp = $this->file . '.' . bin2hex(random_bytes(4)) . '.tmp';
		FileSystem::write($temp, $order->toJson() . "\n");

		// rename() of PHP replaces the file in one step (FileSystem::rename() deletes it first)
		if (!@rename($temp, $this->file)) { // @ is escalated to exception
			FileSystem::delete($temp);
			throw new IOException("Unable to write the menu order '$this->file'. " . Helpers::getLastError());
		}
	}
}
