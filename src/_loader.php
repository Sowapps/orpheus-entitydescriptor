<?php
/**
 * Loader File for the Entity Descriptor sources
 */

use Orpheus\Time\DateTime;

/** @package orpheus-entitydescriptor */
function now(): DateTime {
	return new DateTime();
}

/**
 * @throws Exception
 * @package orpheus-entitydescriptor
 */
function dateTime($time = null): DateTime {
	return new DateTime($time ? sqlDatetime($time) : null);
}
