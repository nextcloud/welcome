<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2026 Nextcloud GmbH and Nextcloud contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\Welcome\AuditLog;

use OCP\Log\Audit\CriticalActionPerformedEvent;

/**
 * Admin audit log operations of this app.
 */
enum Operation: string {
	case ContentSourceUpdated = 'welcome.content_source.updated';
	case WidgetEnabledForAll = 'welcome.widget.enabled_for_all';
	case WidgetDisabled = 'welcome.widget.disabled';
	case SupportContactUpdated = 'welcome.support_contact.updated';

	/**
	 * Builds the audit event; the operation is attached on servers whose event supports it (Nextcloud 36+).
	 *
	 * @param array<string, string|int> $parameters named scalar parameters
	 */
	public function event(string $message, array $parameters = []): CriticalActionPerformedEvent {
		$arguments = [$message, $parameters, false];
		if (method_exists(CriticalActionPerformedEvent::class, 'getOperation')) {
			$arguments[] = $this->value;
		}
		return new CriticalActionPerformedEvent(...$arguments);
	}
}
