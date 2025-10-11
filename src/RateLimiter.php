<?php

class RateLimiter
{
	/**
	 * Check if action is allowed based on rate limit
	 *
	 * @param string $action Action type (e.g., 'create_thread', 'create_comment')
	 * @param int $maxAttempts Maximum attempts allowed
	 * @param int $timeWindow Time window in seconds
	 * @return bool True if allowed, false if rate limited
	 */
	public static function check(string $action, int $maxAttempts, int $timeWindow): bool
	{
		Session::start();
		$identifier = self::getIdentifier();
		$key = $action . '_' . $identifier;

		// Get stored attempts
		if (!isset($_SESSION['rate_limits'])) {
			$_SESSION['rate_limits'] = [];
		}

		$now = time();

		// Initialize or get existing rate limit data
		if (!isset($_SESSION['rate_limits'][$key])) {
			$_SESSION['rate_limits'][$key] = [
				'attempts' => [],
				'blocked_until' => 0
			];
		}

		$rateData = &$_SESSION['rate_limits'][$key];

		// Check if currently blocked
		if ($rateData['blocked_until'] > $now) {
			return false;
		}

		// Clean old attempts outside the time window
		$rateData['attempts'] = array_filter(
			$rateData['attempts'],
			function($timestamp) use ($now, $timeWindow) {
				return ($now - $timestamp) < $timeWindow;
			}
		);

		// Check if limit exceeded
		if (count($rateData['attempts']) >= $maxAttempts) {
			// Block for the time window duration
			$rateData['blocked_until'] = $now + $timeWindow;
			return false;
		}

		return true;
	}

	/**
	 * Record an attempt for rate limiting
	 *
	 * @param string $action Action type
	 */
	public static function recordAttempt(string $action): void
	{
		Session::start();
		$identifier = self::getIdentifier();
		$key = $action . '_' . $identifier;

		if (!isset($_SESSION['rate_limits'])) {
			$_SESSION['rate_limits'] = [];
		}

		if (!isset($_SESSION['rate_limits'][$key])) {
			$_SESSION['rate_limits'][$key] = [
				'attempts' => [],
				'blocked_until' => 0
			];
		}

		$_SESSION['rate_limits'][$key]['attempts'][] = time();
	}

	/**
	 * Get time remaining until unblocked
	 *
	 * @param string $action Action type
	 * @return int Seconds remaining, 0 if not blocked
	 */
	public static function getBlockedTime(string $action): int
	{
		Session::start();
		$identifier = self::getIdentifier();
		$key = $action . '_' . $identifier;

		if (!isset($_SESSION['rate_limits'][$key])) {
			return 0;
		}

		$blockedUntil = $_SESSION['rate_limits'][$key]['blocked_until'];
		$remaining = $blockedUntil - time();

		return max(0, $remaining);
	}

	/**
	 * Get unique identifier for rate limiting (IP + session)
	 *
	 * @return string Identifier hash
	 */
	private static function getIdentifier(): string
	{
		$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
		$sessionId = session_id();

		return hash('sha256', $ip . $sessionId);
	}

	/**
	 * Clean old rate limit data (call periodically)
	 */
	public static function cleanup(): void
	{
		Session::start();

		if (!isset($_SESSION['rate_limits'])) {
			return;
		}

		$now = time();

		foreach ($_SESSION['rate_limits'] as $key => &$data) {
			// Remove if no recent attempts and not blocked
			if (empty($data['attempts']) && $data['blocked_until'] < $now) {
				unset($_SESSION['rate_limits'][$key]);
			}
		}
	}
}
