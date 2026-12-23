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

import { __ } from '@wordpress/i18n';

import { 
    useBlockProps,
    PanelColorSettings,
    InspectorControls
        } from '@wordpress/block-editor';

import { PanelBody, TextControl, ColorPalette, TextareaControl, CheckboxControl } from '@wordpress/components';

import './editor.scss';

export default function Edit( { attributes, setAttributes } ) {


    const newStyle = {
        "--font-color": attributes.fontColor,
        "--form-color-one": attributes.formColorOne,
        "--form-color-two": attributes.formColorTwo,
        "--error-color": attributes.errorColor
    };

    const blockProps = useBlockProps( { style: newStyle } );

    function setTitle(value){
        if(!attributes.showAsPassReset){
            setAttributes({emailTitle: value});
        } else {
             setAttributes({passTitle: value});
        }
    }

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

    return (
        <>
            <InspectorControls>
                <PanelBody title={ __( 'Settings', 'custom-lost-pass' ) }>
                    <CheckboxControl
                        label="Show As Email Verification Form or Password Reset Form"
                        help="Toggle this option on or off."
                        checked={ attributes.showAsPassReset }
                        onChange={ ( value ) => setAttributes( { showAsPassReset: value } ) }
				    />
                    <TextControl
                        label="Enter Form Title"
                        help="Enter a single-line heading for this block."
                        value={ !attributes.showAsPassReset ? attributes.emailTitle : attributes.passTitle }
                        onChange={ ( value ) => setTitle(value) }
                    />
                    <TextControl
                        label="Enter Button Text"
                        help="Enter a single-line heading for this block."
                        value={ attributes.buttonLabel || '' }
                        onChange={ ( value ) => setAttributes( { buttonLabel: value } ) }
                    />         
                    <TextareaControl
                        label={__('Custom Email Message', 'custom-lost-pass')}
                        help={__('Enter multi-line text here.', 'custom-lost-pass')}
                        value={attributes.emailMessage}
                        onChange={(newValue) => setAttributes({ emailMessage: newValue })}
                        rows={4}
                    />           
                    <TextareaControl
                        label={__('Custom Confirmation Email Message', 'custom-lost-pass')}
                        help={__('Enter multi-line text here.', 'custom-lost-pass')}
                        value={attributes.confirmMessage}
                        onChange={(newValue) => setAttributes({ confirmMessage: newValue })}
                        rows={4}
                    />                    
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
                        enableAlpha={ true }
                    />
                    <PanelColorSettings
                        title = { __('Form Error Color')}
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
                        enableAlpha={ true }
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
                        enableAlpha={ true }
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
                        enableAlpha={ true }
                    />
                </PanelBody>
            </InspectorControls>
            <div { ...blockProps } id="custom-login-reg-login-wrapper">
                <div class="custom-login-reg-login-error"></div>
        
                    <h2>
                        { !attributes.showAsPassReset ? attributes.emailTitle : attributes.passTitle }
                    </h2>
                    <div class="title_spacer"></div>
                    { !attributes.showAsPassReset ? ( //------------------- determine which form to display
                            <form name="lostpassform" id="loginform" method="post">
                                <p class="login-username">
                                    <label for="user_login">Username or Email Address</label>
                                    <input type="text" name="log" id="user_login" autocomplete="username" class="input" value="" size="20" placeholder="Username or Email" />
                                </p>
                                <p class="login-submit">
                                    <input type="submit" name="wp-submit" id="wp-submit" class="button button-primary" disabled="true" value={ attributes.buttonLabel } onSubmit={ ( e ) => e.preventDefault()}/>
                                </p>
                            </form>
                    ) : (
                        <div>
                            <div>
                                <span id="pass_length" class="status-text-error">Password length greater than 9 characters</span><br />
                                <span id="pass_match" class="status-text-error">Passwords Match</span><br />
                                <span id="pass_num" class="status-text-error">At least one number</span><br />
                                <span id="pass_spec" class="status-text-error">At least one special character</span><br />
                            </div>
                            <form name="lostpassform" id="loginform" method="post">
                                <p class="login-password">
                                    <label for="user_pass">Password</label>
                                    <input type="password" name="pwd" id="user_pass" autocomplete="current-password" spellcheck="false" class="input" value="" size="20" placeholder="Password" />
                                    <button id="togglePass"><span class="dashicons dashicons-visibility" aria-hidden="true"></span></button>
                                </p>
                                <p class="login-password-conf">
                                    <label for="user_pass">Password</label>
                                    <input type="password" name="pwd_conf" id="user_pass_conf" autocomplete="current-password" spellcheck="false" class="input" value="" size="20" placeholder="Confirm Password" />
                                    <button id="togglePassConf"><span class="dashicons dashicons-visibility" aria-hidden="true"></span></button>
                                </p>
                                <p class="login-submit">
                                    <input type="submit" name="wp-submit" id="wp-submit" class="button button-primary" disabled="true" value={ attributes.buttonLabel } onSubmit={ ( e ) => e.preventDefault()} />
                                </p>
                            </form>
                            </div>
                    )}
        </div>
            
        </>
    );
    
}
