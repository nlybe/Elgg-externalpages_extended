<?php

namespace ExternalPagesExtended\Upgrades;

use Elgg\Database\EntityTable;
use Elgg\Database\Update;
use Elgg\Upgrade\AsynchronousUpgrade;
use Elgg\Upgrade\Result;

/**
 * Migrate the additional pages, which had a subtype per page, to the external_page subtype.
 *
 * The about, terms and privacy pages are migrated by the externalpages plugin.
 */
class MigrateEntities extends AsynchronousUpgrade {

	/**
	 * {@inheritdoc}
	 */
	public function getVersion(): int {
		return 2026123100;
	}

	/**
	 * {@inheritdoc}
	 */
	public function needsIncrementOffset(): bool {
		return false;
	}

	/**
	 * {@inheritdoc}
	 */
	public function shouldBeSkipped(): bool {
		return empty($this->countItems());
	}

	/**
	 * {@inheritdoc}
	 */
	public function countItems(): int {
		$options = $this->getOptions();

		return $options ? elgg_count_entities($options) : 0;
	}

	/**
	 * {@inheritdoc}
	 */
	public function run(Result $result, $offset): Result {
		$options = $this->getOptions(['offset' => $offset]);
		if (!$options) {
			$result->markComplete();
			return $result;
		}

		/** @var \ElggEntity $entity */
		foreach (elgg_get_entities($options) as $entity) {
			// the page name is stored in the title
			$entity->title = $entity->getSubtype();

			$update = Update::table(EntityTable::TABLE_NAME);
			$update->set('subtype', $update->param(\ElggExternalPage::SUBTYPE, ELGG_VALUE_STRING))
				->where($update->compare('guid', '=', $entity->guid, ELGG_VALUE_GUID));

			$update->execute(false);

			$result->addSuccesses();
		}

		return $result;
	}

	/**
	 * Options for elgg_get_entities()
	 *
	 * @param array $options additional options
	 *
	 * @return array empty if there is nothing to migrate
	 */
	protected function getOptions(array $options = []): array {
		// never touch a subtype which belongs to another plugin
		$subtypes = array_filter(expages_extended_custom_pages(), function (string $subtype) {
			return elgg_get_entity_class('object', $subtype) === \ElggUndefinedObject::class;
		});

		// without subtypes all objects would be matched
		if (empty($subtypes)) {
			return [];
		}

		return array_merge([
			'type' => 'object',
			'subtypes' => array_values($subtypes),
			'limit' => 100,
			'batch' => true,
			'batch_inc_offset' => $this->needsIncrementOffset(),
		], $options);
	}
}
