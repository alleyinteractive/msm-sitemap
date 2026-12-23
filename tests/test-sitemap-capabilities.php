<?php
/**
 * WP_Test_Sitemap_Capabilities
 *
 * @package Metro_Sitemap/unit_tests
 */

/**
 * Unit Tests to confirm only administrators can manage sitemap posts.
 */
class WP_Test_Sitemap_Capabilities extends WP_UnitTestCase {

	/**
	 * Verify each role's access to sitemap posts, including posts they authored.
	 *
	 * @dataProvider data_roles
	 *
	 * @param string $role     Role to check.
	 * @param bool   $expected Whether the role can manage sitemap posts.
	 */
	function test_sitemap_post_access( $role, $expected ) {
		$user_id = self::factory()->user->create( array( 'role' => $role ) );
		$caps    = get_post_type_object( Metro_Sitemap::SITEMAP_CPT )->cap;

		$this->assertSame( $expected, user_can( $user_id, $caps->create_posts ), 'create_posts' );
		$this->assertSame( $expected, user_can( $user_id, $caps->edit_posts ), 'edit_posts' );
		$this->assertSame( $expected, user_can( $user_id, $caps->publish_posts ), 'publish_posts' );

		foreach ( array( 'draft', 'publish', 'private' ) as $status ) {
			$sitemap_id = self::factory()->post->create(
				array(
					'post_type'   => Metro_Sitemap::SITEMAP_CPT,
					'post_status' => $status,
					'post_author' => $user_id,
				)
			);

			$this->assertSame( $expected, user_can( $user_id, 'edit_post', $sitemap_id ), "edit_post ($status)" );
			$this->assertSame( $expected, user_can( $user_id, 'delete_post', $sitemap_id ), "delete_post ($status)" );
			$this->assertSame( $expected, user_can( $user_id, 'add_post_meta', $sitemap_id, 'msm_sitemap_xml' ), "add_post_meta ($status)" );
		}
	}

	/**
	 * Roles and whether they can manage sitemap posts.
	 *
	 * @return array[]
	 */
	public static function data_roles() {
		return array(
			'administrator' => array( 'administrator', true ),
			'editor'        => array( 'editor', false ),
			'author'        => array( 'author', false ),
			'contributor'   => array( 'contributor', false ),
		);
	}
}
