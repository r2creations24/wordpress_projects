import { __ } from '@wordpress/i18n';

import { 
	useBlockProps,
	InspectorControls,
    MediaUploadCheck,
    MediaUpload
 		} from '@wordpress/block-editor';

import { 
    ResponsiveWrapper 
        } from '@wordpress/components';

import './editor.scss';

export default function Edit( { attributes, setAttributes } ) {

    const blockProps = useBlockProps();

    const onSelectedImage = (media) => { 
        setAttributes({ img: {url:media.url,id:media.id} }); 
    }

	return (
		<>
		    <InspectorControls>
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
                            {attributes.img.url.length !== 0 && 
                            <div class="img_btn_panel">
                                <ResponsiveWrapper>
									    <img src={attributes.img.url} />
								</ResponsiveWrapper>
                                <div class="img_pick_btn">
                                <MediaUpload
                                    onSelect={ onSelectedImage }
                                    type="image"
                                    value={attributes.img}
                                    render={({ open }) => ( 
                                        attributes.img.url.length !== 0 &&    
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
		<div { ...blockProps }>
            <p>
			{ __(
				'This means nothing here, render.php changes static text.',
				'my-custom-blocks'
			) }
		</p>
        {attributes.img != undefined && 
        <img src={attributes.img.url}/>}
        </div>
		</>
	);
}
