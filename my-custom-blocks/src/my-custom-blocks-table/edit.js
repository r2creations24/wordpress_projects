import { __ } from '@wordpress/i18n';
import './editor.scss';
import { 
    useBlockProps, 
    InspectorControls, 
    RichText, 
    PanelColorSettings } from '@wordpress/block-editor';
import { PanelBody} from '@wordpress/components';
import { __experimentalNumberControl as NumberControl } from '@wordpress/components';

export default function Edit( { attributes, setAttributes } ) {

  const { content } = attributes;

  const newStyle = {
    "--text-color": attributes.textColor,
    "--even-table-row-bg-color": attributes.evenRowColor,
    "--odd-table-row-bg-color": attributes.oddRowColor
  };

  const blockProps = useBlockProps({
    style: newStyle
  });
  
  function updateArray(rows, columns, attributes) {
    console.log(rows + " - " + columns);
    var oldArr = [...attributes.content];
    if (rows > oldArr.length) {
      var diff = rows - oldArr.length;
      for (let i = 0; i < parseInt(diff); i++) {
        var cells = [];
        for (let j = 0; j < parseInt(columns, 10); j++) {
          cells.push("");
        }
        oldArr.push({cells});
    }
    } else if (rows < oldArr.length) {
      var diff = oldArr.length - rows;
      oldArr = oldArr.slice(0, -diff);
    }
    for (let i = 0; i < oldArr.length; i++) {
      if (columns > parseInt(oldArr[i].cells.length, 10)) {
        var diff = columns - oldArr[i].cells.length;
        for (let j = 0; j < parseInt(diff); j++) {
          oldArr[i].cells.push("");
        }
      } else if (columns < parseInt(oldArr[i].cells.length, 10)) {
        var diff = oldArr[i].cells.length - columns;
        var newArr = oldArr[i].cells.slice(0, -diff);
        oldArr[i].cells = newArr;
      }
    }
    setAttributes({ rowCount: rows, columnCount: columns, content: oldArr });
    console.log(oldArr);
  }

  function updateText(idx, index, text, attributes) {
    var oldArr = [...attributes.content];
    oldArr[index].cells[idx] = text;
    setAttributes({ content: oldArr });
  }

  const onChangeTextColor = value => setAttributes({ textColor: value !== undefined ? value : "#ffffff" });

	return (
		<>

			<InspectorControls>
				<PanelBody title={ __( 'Settings', 'my-custom-blocks-table' ) }>
                    <NumberControl
                      __next40pxDefaultSize
                      spinControls='native'
                      label = { __('Configure row count')}
                      isShiftStepEnabled={ true }
                      onChange={ ( value ) => updateArray(value, attributes.columnCount, attributes) }
                      shiftStep={ 1 }
                      min={1}
                      value={ parseInt(attributes.content.length, 10) }
                    />
                    <NumberControl
                      __next40pxDefaultSize
                      spinControls='native'
                      label = { __('Configure column count')}
                      isShiftStepEnabled={ true }
                      onChange={ ( value ) => updateArray(attributes.rowCount, value, attributes) }
                      shiftStep={ 1 }
                      min={2}
                      value={ attributes.content.length > 0 ? parseInt(attributes.content[0].cells.length, 10) : 2 }
                    />
                    <PanelColorSettings
                        title = { __('Configure Colors')}
                        colorSettings={
                            [
                                {
                                    value: attributes.textColor,
                                    onChange: onChangeTextColor,
                                    label: __('Text Color')
                                },
                                {
                                    value: attributes.evenRowColor,
                                    onChange: (value) => setAttributes({ evenRowColor: value !== undefined ? value : "#219b8b"}),
                                    label: __('Even Row Color')
                                },
                                {
                                    value: attributes.oddRowColor,
                                    onChange: (value) => setAttributes({ oddRowColor: value !== undefined ? value : "#21759b"}),
                                    label: __('Odd Row Color')
                                }
                            ]
                        }
                    />
                </PanelBody>
            </InspectorControls>
			<table { ...blockProps }>
						{ content.map((item, index) => {
                  return (
                        <tr key={index} class = { index > 0 ? (index % 2 === 0 ? "even" : "odd") : "empty" }>
							                {item.cells.map((innerContent, idx) => {
                                  return (
                                    <RichText
                                      //id = { index % 2 === 0 ? "even" : "odd" }
                                      tagName="td"
                                      value={ innerContent}
                                      allowedFormats={ [ 'core/bold', 'core/italic' ] } 
                                      onChange={ ( value ) => updateText(idx, index, value, attributes) } 
                                      placeholder={ __( '?...' ) } 
                                    />
                                  )
											        })}       
                        </tr>
                    )
						  })
					  }
			</table>
		</>
	);
}
