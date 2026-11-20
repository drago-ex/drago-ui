<?php declare(strict_types=1);

namespace App\Presentation\Backend\Accessory\Menu\Storage;

use Nette\IOException;
use Nette\Utils\FileSystem;
use Nette\Utils\Helpers;


/**
 * The order in a JSON file (pretty printed, so it can be read and compared). It is written to a temporary file first
 * and renamed over the old one, so a request reading it never gets half of it. A file that cannot be read as an order
 * (edited by hand, an old version) raises a warning, which Tracy logs, and the menu falls back to the default order
 * instead of breaking the administration; the next save replaces the file.
 */
final readonly class FileMenuStorage implements MenuStorage
{
	public function __construct(
		private string $file,
	) {
	}


	public function load(): ?MenuLayout
	{
		if (!is_file($this->file)) {
			return null;
		}

		try {
			return MenuLayout::fromJson(FileSystem::read($this->file));
		} catch (MenuLayoutException $e) {
			trigger_error("Menu order '$this->file' is ignored: {$e->getMessage()}", E_USER_WARNING);
			return null;
		}
	}


	public function save(MenuLayout $layout): void
	{
		$temp = $this->file . '.' . bin2hex(random_bytes(4)) . '.tmp';
		FileSystem::write($temp, $layout->toJson() . "\n");

		// rename() of PHP replaces the file in one step (FileSystem::rename() deletes it first)
		if (!@rename($temp, $this->file)) {
			FileSystem::delete($temp);
			throw new IOException("Unable to write the menu order '$this->file'. " . Helpers::getLastError());
		}
	}
}
