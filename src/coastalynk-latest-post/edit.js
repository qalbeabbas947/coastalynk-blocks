/**
 * Retrieves the translation of text.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-i18n/
 */
import { __ } from '@wordpress/i18n';

import ServerSideRender from '@wordpress/server-side-render';
import {
	Disabled,
	TextControl,
	PanelBody,
	PanelRow,
	SelectControl
} from '@wordpress/components';
/**
 * React hook that is used to mark the block wrapper element.
 * It provides all the necessary props like the class name.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-block-editor/#useblockprops
 */
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';

/**
 * Lets webpack process CSS, SASS or SCSS files referenced in JavaScript files.
 * Those files can contain any CSS code that gets applied to the editor.
 *
 * @see https://www.npmjs.com/package/@wordpress/scripts#using-css
 */
import './editor.scss';
import metadata from './block.json';
/**
 * The edit function describes the structure of your block in the context of the
 * editor. This represents what the editor will render when the block is used.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-edit-save/#edit
 *
 * @return {Element} Element to render.
 */
export default function Edit({ attributes , setAttributes }) {

	let post_type 		= attributes.post_type;
	let category 		= attributes.category;
	let limit 			= attributes.limit;
	let listing_type 	= attributes.listing_type;
	let featured_posts  = attributes.featured_posts;
	const blockProps = useBlockProps( {
		className: 'coastalynk-blocks coastalynk-blocks-reviews'
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'coastalynk-blocks' ) } initialOpen={ true } >
					<PanelRow>
						<SelectControl
							label="Listing Type"
							value={ listing_type }
							options={ [
								{ label: 'listing', value: __("listing", "coastalynk-blocks") },
								{ label: 'sidebar', value: __("Sidebar", "coastalynk-blocks") },
							] }
							onChange={listing_type => setAttributes({ listing_type })}
							__nextHasNoMarginBottom
						/>
					</PanelRow>
					<PanelRow>
						<TextControl
							label={__("Product Type Slug", "coastalynk-blocks")}
							value={post_type}
							onChange={post_type => setAttributes({ post_type })}
						/>
					</PanelRow>
					<PanelRow>
						<TextControl
							label={__("Category IDs(Comma Separated)", "coastalynk-blocks")}
							value={category}
							onChange={category => setAttributes({ category })}
						/>
					</PanelRow>
					<PanelRow>
						<TextControl
							label={__("Limit", "coastalynk-blocks")}
							value={limit}
							onChange={limit => setAttributes({ limit })}
						/>
					</PanelRow>
					<PanelRow>
						<TextControl
							label={__("Featured Posts(Comma Separated)", "coastalynk-blocks")}
							value={featured_posts}
							onChange={featured_posts => setAttributes({ featured_posts })}
						/>
					</PanelRow>
					
				</PanelBody>
			</InspectorControls>
			<div { ...blockProps }>
				<Disabled>
					<ServerSideRender
						block={ metadata.name }
						skipBlockSupportAttributes
						attributes={ attributes }
					/>
				</Disabled>
			</div>
		</>
	);
}
