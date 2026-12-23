import { __ } from '@wordpress/i18n';

import { 
	useBlockProps,
	PanelColorSettings,
	InspectorControls
 		} from '@wordpress/block-editor';

import { 
    PanelBody
        } from '@wordpress/components';

import './editor.scss';

import { useRef, useEffect, useState } from '@wordpress/element';

import './editor.scss';

import '../../assets/scripts/custom_threejs.js';
/*  import * as THREE from 'three';

import { MTLLoader } from '../../assets/scripts/MTLLoader.js';
import { OBJLoader } from '../../assets/scripts/OBJLoader.js';
import { OrbitControls } from '../../assets/scripts/OrbitControls.js'; */ 

export default function Edit( { attributes, setAttributes } ) {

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

	const [ lightInt, setlightInt ] = useState( 20 );
	//let lightInt = 20;

	const ref = useRef();
    const parentref = useRef();

	let pointLight, camera, object;

			function changeLight(value){
				//console.log(value);
				//lightInt = value;
				setlightInt(value);
				//if(pointLight !== null) {
					//camera.remove( pointLight );
				//}
						
				//pointLight = new THREE.PointLight( 0xffffff, lightInt );
				//camera.add( pointLight );
			}

			function changeColorTint(){
				object.traverse(function (child) {
					if (child.isMesh) {
						// Access the material of the child mesh here
						child.material.color.set(randomColor());
					}
				});
			}

			function randomColor(){
				return Math.floor(Math.random() * 0xffffff);
			}

	useEffect(() => {

            let scene, renderer;

			let material;

			init();

			function init() {

				camera = new THREE.PerspectiveCamera( 45, window.innerWidth / window.innerHeight, 0.1, 200 );
				camera.aspect = parentref.current.clientWidth / parentref.current.clientWidth;
				camera.updateProjectionMatrix();
				camera.position.z = 6;

				// scene

				scene = new THREE.Scene();
				const ambientLight = new THREE.AmbientLight( 0xffffff );
				scene.add( ambientLight );

				pointLight = new THREE.PointLight( 0xffffff, lightInt );
				camera.add( pointLight );
				scene.add( camera );

				// manager

				function loadModel() {

					object.traverse( function ( child ) {

						if ( child.isMesh ) {
							console.log(material);
							child.material = material;
							//child.material = material;
							//child.material.map = texture;
							//child.material.displacementMap = texture2;
							//child.material.displacementScale = 0.1;
							//child.material.displacementBias = 0;
							//child.material.normalMap = texture3;
							child.material.shininess = 0.0;
						}

					} );
					
					//object.position.y =  0.25;
					object.rotation.y = .55;
					object.rotation.x = .55;
					//object.position.z = -5;

					//mesh = new THREE.Object3D();
					//mesh.position.z = -6;
					//mesh.add( object );
					//scene.add( mesh );

					//object.scale.setScalar( 0.01 );
					scene.add( object );


					animate();
					//render();

				}

				const manager = new THREE.LoadingManager( loadModel );

				const textureLoader = new THREE.TextureLoader( manager );
				const texture = textureLoader.load( '../wp-content/plugins/my-custom-blocks/assets/models/Bricks101_2K-JPG_Color.jpg', render );
				const texture2 = textureLoader.load( '../wp-content/plugins/my-custom-blocks/assets/models/Bricks101_2K-JPG_Displacement.jpg', render );
				//const texture3 = textureLoader.load( './models/example_normal.jpg', render );
				texture.colorSpace = THREE.SRGBColorSpace;

								// texture

				const materialLoader = new MTLLoader()
					.setPath('../wp-content/plugins/my-custom-blocks/assets/models/')
					.load( 'cube.mtl', function ( materials ) {

						materials.preload();
						material = materials.getAsArray()[0];

					} );
					
				// model

				function onProgress( xhr ) {

					if ( xhr.lengthComputable ) {

						const percentComplete = xhr.loaded / xhr.total * 100;
						console.log( 'model ' + percentComplete.toFixed( 2 ) + '% downloaded' );

					}

				}

				function onError() {}

				const loader = new OBJLoader( manager );
				loader.load( '../wp-content/plugins/my-custom-blocks/assets/models/cube.obj', function ( obj ) {

					object = obj;
					
				}, onProgress, onError );

				//

				renderer = new THREE.WebGLRenderer( { antialias: true, alpha: true, canvas: ref.current } );
				//renderer.setPixelRatio( window.devicePixelRatio );
				renderer.setSize( parentref.current.clientWidth * .50, parentref.current.clientWidth * .50);
			    //var center = ref.current;
				//center.appendChild( renderer.domElement );

				//

				const controls = new OrbitControls( camera, renderer.domElement );
				controls.minDistance = 4;
				controls.maxDistance = 15;
				controls.addEventListener( 'change', render );

				//

				window.addEventListener( 'resize', onWindowResize );

			}

			function onWindowResize() {

				camera.aspect = parentref.current.clientWidth / parentref.current.clientWidth;
				camera.updateProjectionMatrix();

				renderer.setSize( parentref.current.clientWidth * .50, parentref.current.clientWidth * .50 );

			}

			function render() {

				renderer.render( scene, camera );

			}

			function animate(){
				requestAnimationFrame(animate);

				object.rotation.y +=.002;
				object.rotation.x +=.001;

				// select the Z world axis
				//const myAxis = new THREE.Vector3(0, 1, 0);
				// rotate the mesh 45 on this axis
				//mesh.rotateOnAxis(myAxis, THREE.MathUtils.degToRad(2));
				renderer.setClearColor(0xffffff, 0);
				render();
				//renderer.render( scene, camera );
			}

	}, [lightInt]);



	return (
		<>
		    <InspectorControls>
                <PanelBody title={ __( 'Settings', 'my-custom-blocks-threejs' ) }>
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
            </InspectorControls>
			<div { ...blockProps } ref={parentref}>
                <div class="threejs_example">
				<input type="range" min="0" max="150" value={lightInt} onChange={(event) => changeLight(event.target.value)}/>
				<input type="button" value="Change Color Tint" onClick={changeColorTint}></input>
				    <canvas ref={ref} width="450px" height="450px" ></canvas>
                </div>
			</div>
		
		</>
	);
}
