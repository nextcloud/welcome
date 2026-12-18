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
}
