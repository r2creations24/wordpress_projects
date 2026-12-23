/**
 * Retrieves the translation of text.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-i18n/
 */
//import { __ } from '@wordpress/i18n';
/**
 * React hook that is used to mark the block wrapper element.
 * It provides all the necessary props like the class name.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/packages/packages-block-editor/#useblockprops
 */
//import { useBlockProps } from '@wordpress/block-editor';
/**
 * Lets webpack process CSS, SASS or SCSS files referenced in JavaScript files.
 * Those files can contain any CSS code that gets applied to the editor.
 *
 * @see https://www.npmjs.com/package/@wordpress/scripts#using-css
 */
//import './editor.scss';

/**
 * The edit function describes the structure of your block in the context of the
 * editor. This represents what the editor will render when the block is used.
 *
 * @see https://developer.wordpress.org/block-editor/reference-guides/block-api/block-edit-save/#edit
 *
 * @return {Element} Element to render.
 */
/* export default function Edit() {
	return (
		<p { ...useBlockProps() }>
			{ __(
				'Custom User Login Reg – hello from the editor!',
				'user-login-reg'
			) }
		</p>
	);
} */
//----------------------------------------------------------------------------

import { __ } from '@wordpress/i18n';

import { 
	useBlockProps,
	PanelColorSettings,
	InspectorControls
 		} from '@wordpress/block-editor';

import { PanelBody, TextControl, ColorPalette, SelectControl, Spinner } from '@wordpress/components';

import ServerSideRender from '@wordpress/server-side-render';

import { useRef, useEffect } from '@wordpress/element';

import { useEntityRecords } from '@wordpress/core-data';

import './editor.scss';

import metadata from './block.json';

export default function Edit( { attributes, setAttributes } ) {

	const containerRef = useRef();

	const newStyle = {
        "--font-color": attributes.fontColor,
		"--form-color-one": attributes.formColorOne,
        "--form-color-two": attributes.formColorTwo,
        "--error-color": attributes.errorColor
    };

    const blockProps = useBlockProps( { style: newStyle, ref: containerRef } );

    const { lostpassUrl } = attributes;

	// Fetch published pages from the WordPress REST API
	const { records: pages, isResolving } = useEntityRecords( 'postType', 'page', {
		per_page: -1, // Fetch all pages (up to 100 by default in WP REST API)
		status: 'publish',
		orderby: 'title',
		order: 'asc',
	} );

	// Format pages into { label, value } options for SelectControl
	const pageOptions = [
		{ label: __( 'Select a page...', 'your-text-domain' ), value: 0 },
		...( pages
			? pages.map( ( page ) => ( {
					label: page.title.rendered || __( '(No title)', 'your-text-domain' ),
					value: page.id,
			  } ) )
			: [] ),
	];

	function setfontColor(value){
        if(value === undefined){
            setAttributes({fontColor: "#ffffff"});
        } else {
             setAttributes({fontColor: value});
        }
    }

	function setformColorOne(value){
        if(value === undefined){
            setAttributes({formColorOne: "#6a11cb"});
        } else {
             setAttributes({formColorOne: value});
        }
    }

    function setformColorTwo(value){
        if(value === undefined){
            setAttributes({formColorTwo: "#2575fc"});
        } else {
             setAttributes({formColorTwo: value});
        }
    }

    function seterrorColor(value){
        if(value === undefined){
            setAttributes({errorColor: "#ff8888"});
        } else {
             setAttributes({errorColor: value});
        }
    }

	//use effect ensures the block of code fires after DOM is complete
    useEffect( () => {
        const container = containerRef.current;
        if ( ! container ) {
            return;
        }

        // Function to update your UI once the PHP HTML is in the DOM
        const updateUI = () => {
            // Query inside containerRef (not document) to support editor iframes
            const targetElement = container.querySelector( '#custom-login-reg-login-wrapper' );
            if ( ! targetElement ) {
                return;
            }

            // Prevent running twice on the same rendered markup
            if ( targetElement.dataset.jsInitialized ) {
                return;
            }
            targetElement.dataset.jsInitialized = 'true';

            // --- YOUR UI UPDATE JS GOES HERE ---
            //targetElement.classList.add( 'ui-ready' );
/* 			var elements = targetElement.querySelectorAll('label');
        	elements.forEach(element =>{
                element.after(document.createElement('br'));
            }); */
            targetElement.querySelector('#user_login').placeholder = 'Username or Email';
            targetElement.querySelector('#user_pass').placeholder = 'Password';
            targetElement.querySelector('#wp-submit').disabled = true;
            var showButton = document.createElement('button');
            showButton.id = "togglePass";
            showButton.innerHTML = '<span class="dashicons dashicons-visibility" aria-hidden="true"></span>';
            //showButton.textContent = "Show";
            targetElement.querySelector('.login-password').append(showButton);
        };

        // Run once immediately in case content is already cached/rendered
        updateUI();

        // Watch for ServerSideRender finishing its REST API fetch or re-rendering
        const observer = new MutationObserver( () => {
            updateUI();
        } );

        observer.observe( container, {
            childList: true
        } );

        // Clean up observer when the block unmounts
        return () => observer.disconnect();
    }, [ attributes ] ); // Re-attach when attributes change and trigger a re-render


	return (
		<>
		    <InspectorControls>
                <PanelBody title={ __( 'Settings', 'user-login-reg' ) }>
					<TextControl
                        label="Enter Form Title"
                        help="Enter a single-line heading for this block."
                        value={ attributes.title || '' }
                        onChange={ ( value ) => setAttributes( { title: value } ) }
                    />
					<TextControl
                        label="Enter Button Text"
                        help="Enter a single-line heading for this block."
                        value={ attributes.buttonLabel || '' }
                        onChange={ ( value ) => setAttributes( { buttonLabel: value } ) }
                    />   
                    <SelectControl
                        label="Redirect Url"
                        value={ attributes.redirectUrl }
                        options={ [
                            { label: 'Home Page', value: '0' },
                            { label: 'Dashboard', value: '1' }
                        ] }
                        onChange={ ( newredirectUrl ) => setAttributes( { redirectUrl: newredirectUrl } ) }
                    />
                    <PanelBody title={ __( 'Lost Password Page', 'your-text-domain' ) }>
                        { isResolving ? (
                            <Spinner />
                        ) : (
                            <SelectControl
                                label={ __( 'Choose a Page', 'your-text-domain' ) }
                                value={ lostpassUrl }
                                options={ pageOptions }
                                onChange={ ( val ) =>
                                    setAttributes( { lostpassUrl: Number( val ) } )
                                }
                            />
                        ) }
                    </PanelBody>                                     
                    <PanelColorSettings
                        title = { __('Font Color')}
                        colorSettings={
                            [
                                {
                                    value: attributes.fontColor,
                                    onChange: (value) => setfontColor(value),
                                    label: __('Font Color')
                                }
                            ]
                        }
                    />
                    <ColorPalette
                        value={ attributes.fontColor }
                        onChange={ ( newColor ) => setfontColor( newColor ) }
                        enableAlpha={ true } // Enables opacity/transparency slider in the ColorPicker
                    />
                    <PanelColorSettings
                        title = { __('Login Error Color')}
                        colorSettings={
                            [
                                {
                                    value: attributes.errorColor,
                                    onChange: (value) => seterrorColor(value),
                                    label: __('Error Color')
                                }
                            ]
                        }
                    />
                    <ColorPalette
                        value={ attributes.errorColor }
                        onChange={ ( newColor ) => seterrorColor( newColor ) }
                        enableAlpha={ true } // Enables opacity/transparency slider in the ColorPicker
                    />                    
					<PanelColorSettings
                        title = { __('First Form Color')}
                        colorSettings={
                            [
                                {
                                    value: attributes.formColorOne,
                                    onChange: (value) => setformColorOne(value),
                                    label: __('First Form Color')
                                }
                            ]
                        }
                    />
                    <ColorPalette
                        value={ attributes.formColorOne }
                        onChange={ ( newColor ) => setformColorOne( newColor ) }
                        enableAlpha={ true } // Enables opacity/transparency slider in the ColorPicker
                    />
                    <PanelColorSettings
                        title = { __('Second Form Color')}
                        colorSettings={
                            [
                                {
                                    value: attributes.formColorTwo,
                                    onChange: (value) => setformColorTwo(value),
                                    label: __('Second Form Color')
                                }
                            ]
                        }
                    />
                    <ColorPalette
                        value={ attributes.formColorTwo }
                        onChange={ ( newColor ) => setformColorTwo( newColor ) }
                        enableAlpha={ true } // Enables opacity/transparency slider in the ColorPicker
                    />
                </PanelBody>
            </InspectorControls>
		<div { ...blockProps }>
			<ServerSideRender
					block={ metadata.name }
					attributes={ attributes }
				/>
		</div>
			
		</>
	);
	
}
