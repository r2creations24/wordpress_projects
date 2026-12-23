import { __ } from '@wordpress/i18n';

import { 
	useBlockProps,
	PanelColorSettings,
	InspectorControls,
    InnerBlocks
 		} from '@wordpress/block-editor';

import { 
    PanelBody,
    TextControl,
    BaseControl
        } from '@wordpress/components';

import './editor.scss';

export default function Edit( { attributes, setAttributes } ) {

	const newStyle = {
        "--bg-content-color": attributes.bgContentColor,
        "--shadow-color": attributes.shadowColor
    };

    const blockProps = useBlockProps( { style: newStyle } );

    function setBgContentColor(value){
        if(value === undefined){
            setAttributes({bgContentColor: "#611e1ea1"});
        } else {
             setAttributes({bgContentColor: value});
        }
    }

    function setShadowColor(value){
        if(value === undefined){
            setAttributes({shadowColor: "#000000"});
        } else {
             setAttributes({shadowColor: value});
        }
    }

	return (
		<>
		    <InspectorControls>
                <PanelBody title={ __( 'Settings', 'my-custom-blocks-vertical-title' ) }>
                    <PanelColorSettings
                        title = { __('Configure Colors')}
                        colorSettings={
                            [
                                {
                                    value: attributes.bgContentColor,
                                    onChange: (value) => setBgContentColor(value),
                                    label: __('Content Background')
                                },
                                {
                                    value: attributes.shadowColor,
                                    onChange: (value) => setShadowColor(value),
                                    label: __('Shadow')
                                }
                            ]
                        }
                    />
                    <BaseControl __nextHasNoMarginBottom>
                        <BaseControl.VisualLabel>Title</BaseControl.VisualLabel>
                            <TextControl
                                __nextHasNoMarginBottom
                                __next40pxDefaultSize
                                value= {attributes.headerText}
                                onChange={ ( value ) => setAttributes({ headerText : value}) } 
                                placeholder={ __( 'Lorem Ipsum' ) } 
                            />
                    </BaseControl>
                </PanelBody>
            </InspectorControls>
            <div { ...blockProps }>
                <h1 class="header">{ attributes.headerText }</h1>
                <div class="content">
                    <InnerBlocks 
                        allowedBlocks={ [ 'core/image', 'core/paragraph', 'core/group' ] }
                        //templateLock="all"
                        //renderAppender={ false }
                        //defaultBlock={['core/paragraph', {placeholder: "Lorem ipsum..."}]} directInsert
                    />
                </div>
            </div>
		</>
	);
}
