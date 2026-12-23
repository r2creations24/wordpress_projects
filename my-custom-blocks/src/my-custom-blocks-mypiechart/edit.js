import { __ } from '@wordpress/i18n';

import { 
	useBlockProps,
	PanelColorSettings,
	InspectorControls
 		} from '@wordpress/block-editor';

import { 
    PanelBody,
    CardBody,
    TextControl,
    __experimentalNumberControl as NumberControl,
    Button,
    PanelRow,
    BaseControl
        } from '@wordpress/components';

import './editor.scss';

import { useRef, useEffect } from '@wordpress/element';
import CustomPieChart from '../../assets/scripts/custom_piechart.js';

export default function Edit( { attributes, setAttributes } ) {
    const pieChartRef = useRef();
    const centerRef = useRef();
    const listRef = useRef();


	const newStyle = {
        "--bg-color": attributes.bgColor
    };

    const { list } = attributes;
    
    const blockProps = useBlockProps( { style: newStyle } );

	function setBgColor(value){
        if(value === undefined){
            setAttributes({bgColor: "#219b8b"});
        } else {
             setAttributes({bgColor: value});
        }
    }

    function randomColor(){
		return Math.floor(Math.random() * 0xffffff).toString(16);
	}

    function changeColor(index, value, attributes){
        if(value === undefined){
            value = "#" + randomColor();
        }
        var newList = [...list];
        var arr = newList[index];
        arr.color = value;
        newList[index] = arr;
        setAttributes({list: newList});
        console.log(attributes.list);
    }

    function changeText(index, value, attributes){
        var newList = [...list];
        var arr = newList[index];
        arr.text = value;
        newList[index] = arr;
        //newList[index] = {text: value, color: newList[index].color};
        setAttributes({list: newList});
        console.log(attributes.list);
    }

    function changeValue(index, value, attributes){
        if(value === undefined || value.length === 0){
            value = 0;
        }
        var newList = [...list];
        var arr = newList[index];
        arr.value = value;
        newList[index] = arr;
        //newList[index] = {text: value, color: newList[index].color};
        setAttributes({list: newList});
        console.log(attributes.list);
    }

    function addMoreToData(){
        var newList = [...list];
        var arr = {value: 100, color: "#" + randomColor(), text: "Sample"};
        newList.push(arr);
        setAttributes({list: newList});
        console.log(attributes.list);
    }

    function removeLastData(){
        var newList = [...list];
        setAttributes({list: newList.slice(0, -1)});
        console.log(attributes.list);
    }

    useEffect(() => {
        
        var myPieChart = new MyPieChart(centerRef.current, pieChartRef.current, listRef.current, attributes.list);
        myPieChart.init();

    }, [attributes.list]);

	return (
		<>
		    <InspectorControls>
                <PanelBody title={ __( 'Settings', 'my-custom-blocks-mypiechart' ) }>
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
                <PanelBody title={ __( 'Data Input', 'my-custom-blocks-mypiechart' ) }>
                    <BaseControl __nextHasNoMarginBottom>
                        <BaseControl.VisualLabel>Chart Title</BaseControl.VisualLabel>
                            <TextControl
                                __nextHasNoMarginBottom
                                __next40pxDefaultSize
                                value= {attributes.title}
                                onChange={(value) => setAttributes({title : value})}
                                placeholder={ __( 'Edit Title Name' ) } 
                            />
                    </BaseControl>
                    <PanelRow>
                        <Button
                            variant="primary"
                            onClick={  addMoreToData } >
                            Add More To Data
                        </Button>
                   </PanelRow>
                    <PanelRow>
                        <Button
                            variant="primary"
                            onClick={  removeLastData } >
                            Remove Last Entry
                        </Button>
                   </PanelRow>
                </PanelBody>
                    { attributes.list.map((item, index) => {
                        return (
                            <PanelBody 
                            level={ 4 }
                            title= { `Entry: ${index + 1}` }>
                                <CardBody>
                                    <BaseControl __nextHasNoMarginBottom>
                                    <BaseControl.VisualLabel>Name</BaseControl.VisualLabel>
                                        <TextControl
                                            __nextHasNoMarginBottom
                                            __next40pxDefaultSize
                                            value= {item.text}
                                            onChange={(value) => changeText(index, value, attributes)}
                                            placeholder={ __( 'Edit Data Text' ) } 
                                        />
                                    </BaseControl>
                                    <BaseControl __nextHasNoMarginBottom>
                                        <BaseControl.VisualLabel>Value</BaseControl.VisualLabel>
                                        <NumberControl 
                                            __next40pxDefaultSize
                                            spinControls='native'
                                            min={ 0 }
                                            value={ item.value }
                                            onChange={ (value) => changeValue(index, value, attributes) }
                                        />
                                    </BaseControl>
                                    <PanelColorSettings
                                        colorSettings={
                                            [
                                                {
                                                    value: item.color,
                                                    onChange: (value) => changeColor(index, value, attributes),
                                                    label: __('Data Color')
                                                }
                                            ]
                                        }
                                    /> 
                                </CardBody>
                            </PanelBody>
                            )
                        }
                    )}
            </InspectorControls>
		<div { ...blockProps }>
            <div><h1 class="header">{attributes.title}</h1></div>
            <div class="center" ref={ centerRef }>
                <canvas ref={ pieChartRef } id="piechartTest" width="450px" height="450px" ></canvas>
                <ul id="list" ref={ listRef }>
                    <li><span> _ </span>One</li>
                    <li><span> _ </span>Two</li>
                    <li><span> _ </span>Three</li>
                </ul>
            </div>
        </div>
		</>
	);
}