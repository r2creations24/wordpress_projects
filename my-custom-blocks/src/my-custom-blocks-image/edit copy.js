import { __ } from '@wordpress/i18n';

import { 
	useBlockProps,
	PanelColorSettings,
	InspectorControls,
    MediaUploadCheck,
    MediaUpload
 		} from '@wordpress/block-editor';

import { 
    PanelBody,
    ResponsiveWrapper 
        } from '@wordpress/components';

import './editor.scss';

export default function Edit( { attributes, setAttributes } ) {

    const { img } = attributes;
	const newStyle = {
        "--bg-color": attributes.bgColor
    };

    const blockProps = useBlockProps( { style: newStyle } );

	function setBgColor(value){
        if(value === undefined){
            setAttributes({bgColor: "#219b8b"});
        } else {
             setAttributes({bgColor: value});
        }
    }

    const onSelectedImage = (media) => { 
        var newArr = [{ ...attributes.img }];
        newArr.splice(0, newArr.length);
        newArr.push({"url":media.url, "id": media.id});
        //newArr.url = media.url;
        //newArr.id = media.id; 
        console.log(newArr);
        setAttributes({ img: newArr }); 
    }

	return (
		<>
		    <InspectorControls>
                <PanelBody title={ __( 'Settings', 'my-custom-blocks' ) }>
                    <PanelColorSettings
                        title = { __('Configure Color')}
                        colorSettings={
                            [
                                {
                                    value: attributes.bgColor,
                                    onChange: (value) => setBgColor(value),
                                    label: __('Background Color')
                                }
                            ]
                        }
                    />

                </PanelBody>
                <MediaUploadCheck>
                    <MediaUpload
                        onSelect={ onSelectedImage }
                        type="image"
                        value={attributes.img}
                        render={({ open }) => ( 
                            attributes.img === undefined &&
                            <div class="img_pick_btn">
                                <button onClick={open}>
                                    Pick an Image
                                </button>
                            </div>
                        )}
                    />
                    { attributes.img !== undefined && 
                        <MediaUploadCheck>
                            
                            {attributes.img[0].url.length !== 0 && 
                            <div class="img_btn_panel">
                                <ResponsiveWrapper>
									    <img src={attributes.img[0].url} />
								</ResponsiveWrapper>
                                <div class="img_pick_btn">
                                <MediaUpload
                                    onSelect={ onSelectedImage }
                                    type="image"
                                    value={attributes.img[0]}
                                    render={({ open }) => ( 
                                        attributes.img[0].url.length !== 0 &&    
                                            <button onClick={open}>
                                                Replace Image
                                            </button>
                                            )
                                        }
                                />
                            
                                    <button onClick={() => setAttributes({ img: undefined })} >
                                                Remove Image
                                    </button>
                                    </div>
                                </div>
                           }
                    </MediaUploadCheck>
                }
                </MediaUploadCheck>
            </InspectorControls>
		<p { ...blockProps }>
			{ __(
				'This means nothing here, render.php changes static text.',
				'my-custom-blocks'
			) }
		</p>
        {attributes.img != undefined && 
        <img src={attributes.img[0].url}/>}
		</>
	);
}
