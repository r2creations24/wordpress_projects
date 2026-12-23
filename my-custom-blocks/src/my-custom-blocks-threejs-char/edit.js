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

	let camera, scene, renderer, clock, mixer, model;

	let currentAnim;

	const [ lightInt, setLightInt ] = useState( 7500 );

	const [ spotLight, setSpotLight ] = useState( "" );

	const [ obj, setModel ] = useState( "" );

	const [ box, setMaterialBox ] = useState( "" );

	const [ floor, setMaterialFloor ] = useState( "" );	

	const [ arr, setArr ] = useState( [] );

	const [ animArr, setAnimArr ] = useState( [] );

	const ref = useRef();
    const parentref = useRef();
	const animationsref = useRef();

			function changeSpotLight(value){
				setLightInt(value);
				if(!spotLight) return;
				spotLight.intensity = lightInt;
			}

			function changeTPose(){
				if(currentAnim < 0) return;
				animArr[currentAnim].fadeOut(1.0);	
				currentAnim = -1;			
			}	
		
			function changeWalkAnim(){
				if(currentAnim > -1){
					animArr[2].reset();
					animArr[currentAnim].crossFadeTo(animArr[2], 1.0);
					currentAnim = 2;
				} else {
					currentAnim = 2;
					animArr[currentAnim].reset();
					animArr[currentAnim].play();
					animArr[currentAnim].fadeIn(1.0);
				}
			}	

			function changeIdleAnim(){
				if(currentAnim > -1){
					animArr[0].reset();
					animArr[currentAnim].crossFadeTo(animArr[0], 1.0);
					currentAnim = 0;
				} else {
					currentAnim = 0;
					animArr[currentAnim].reset();
					animArr[currentAnim].play();
					animArr[currentAnim].fadeIn(1.0);
				}
			}

			function changeOldIdleAnim(){
				if(currentAnim > -1){
					animArr[1].reset();
					animArr[currentAnim].crossFadeTo(animArr[1], 1.0);
					currentAnim = 1;
				} else {
					currentAnim = 1;
					animArr[currentAnim].reset();
					animArr[currentAnim].play();
					animArr[currentAnim].fadeIn(1.0);
				}
			}		

			function changeModelColorTint(){
				if(!obj) return;
				obj.traverse(function (child) {
					if (child.isMesh) {
						// Access the material of the child mesh here
						if(child.name !== "baseobjMesh")
							child.material.color.set(randomColor());
					}
				});
			}

			function changeMatColorTint(){
				if(!box || !floor) return;
				box.material.color.set(randomColor());
				floor.material.color.set(randomColor());
			}
			
			function randomColor(){
				return Math.floor(Math.random() * 0xffffff);
			}

			const changeAnim = (value) => {
				if(value === 0){
					changeIdleAnim();
				} else if(value === 1){
					changeOldIdleAnim();
				} else if(value === 2){
					changeWalkAnim();
				} else {
					changeTPose();
				}					
			}

	useEffect(() => {


			init();

			function init() {
				clock = new THREE.Clock();

				camera = new THREE.PerspectiveCamera( 45, 1, 0.1, 200 );
				camera.aspect = parentref.current.clientWidth / parentref.current.clientWidth;
				
				camera.position.z += 75;
				camera.position.y += 25;
				camera.position.x -= 15;

				// scene

				scene = new THREE.Scene();

				const ambientLight = new THREE.AmbientLight( 0xffffff );
				scene.add( ambientLight );

				const light = new THREE.SpotLight( 0xffffff, lightInt );
				light.position.set(-20, 40, 15);
				light.target.position.y += 10;
				light.castShadow = true; 				
				light.angle = Math.PI / 6;
				light.penumbra = 1;
				light.decay = 2;
				light.distance = 100;
				light.shadow.mapSize.width = 1024;
				light.shadow.mapSize.height = 1024;
				light.shadow.camera.near = 1;
				light.shadow.camera.far = 10;
				light.shadow.focus = 2; 
				
				scene.add( light );

				const helper = new THREE.SpotLightHelper( light, 10 );
				scene.add( helper );

				setSpotLight(light);

				scene.add( camera );


 				const loader = new GLTFLoader().setPath( '../wp-content/plugins/my-custom-blocks/assets/models/' );
				loader.load( 'maximo.gltf', function ( gltf ) {

					model = gltf.scene;

					gltf.scene.traverse( ( object ) => {
						// Access the material of the mesh
						if ( object.isMesh ) {
							object.castShadow = true;
							object.receiveShadow = true;
						}
					} );

					mixer = new THREE.AnimationMixer( model );
					animationsref.current.innerHTML = "";
					gltf.animations.forEach( ( clip ) => {
						console.log(clip.name);
						setArr(arr, arr.push(clip.name));
						setArr(animArr, animArr.push(mixer.clipAction( clip )));
					} );
					
					setArr([...arr, "T-Pose"]);
						// plane
					const plane = new THREE.BoxGeometry(20, 20, 1, 1);
					const materialFloor = new THREE.MeshPhongMaterial({ color: randomColor() });

					//floor
					const fl = new THREE.Mesh(plane, materialFloor);
					fl.position.set(model.position.x, model.position.y-0.5, model.position.z);
					fl.rotation.x = Math.PI / 2 * 45;
					fl.receiveShadow = true;
					scene.add(fl);

					//backwall
					const backwall = new THREE.Mesh(plane, materialFloor);
					backwall.position.set(model.position.x, model.position.y + 9, model.position.z - 10);
					backwall.receiveShadow = true;
					scene.add(backwall);

					//sidewall
					const sidewall = new THREE.Mesh(plane, materialFloor);
					sidewall.position.set(model.position.x + 10, model.position.y + 9, model.position.z);
					sidewall.rotation.y = Math.PI / 2 * 135;
					sidewall.receiveShadow = true;
					scene.add(sidewall);

					const meshBox = new THREE.BoxGeometry(1, 1, 1, 1);
					const materialBox = new THREE.MeshPhongMaterial({ color: randomColor() });
					const bx = new THREE.Mesh(meshBox, materialBox);
					bx.position.set(model.position.x, model.position.y + 20, model.position.z-5);
					bx.castShadow = true;
					scene.add( bx );

					setMaterialBox(bx);
					setMaterialFloor(fl);

					//play then reset animation; weird glitch otherwise
					currentAnim = 0;
					animArr[currentAnim].play();
					animArr[currentAnim].fadeOut(1.0);	
					currentAnim = -1;
					
					scene.add( model );
					
					setModel(model);

					animate();
			
				} ); 
                
				renderer = new THREE.WebGLRenderer( { antialias: true, alpha: true, canvas: ref.current } );
				renderer.setSize( parentref.current.clientWidth * .50, parentref.current.clientWidth * .50);
				renderer.shadowMap.enabled = true;
        		renderer.shadowMap.type = THREE.PCFSoftShadowMap;

				const controls = new OrbitControls( camera, renderer.domElement );
				controls.minDistance = 4;
				controls.maxDistance = 100;
				controls.addEventListener( 'change', render );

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

  				if ( mixer ) mixer.update( clock.getDelta() );

				renderer.setClearColor(0xffffff, 0);
				render();
			}


	}, []);

	return (
		<>
		    <InspectorControls>
                <PanelBody title={ __( 'Settings', 'my-custom-blocks-threejs-char' ) }>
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
                <canvas ref={ref} width="450px" height="450px" id="threejs_canvas"></canvas>
				<input type="range" value={lightInt} min="0" max="10000" step="100" onChange={(event) => changeSpotLight(event.target.value)}/>
				<div id="threejs_example">
					<div class="colors">
						<input type="button" value="Box / Plane Color" onClick={changeMatColorTint} />
						<input type="button" value="Model Color" onClick={changeModelColorTint} />
					</div>
					<p>Choose Animation:</p>
					<div ref={animationsref}>
					{arr.map((item, index)=>{
						return (
						<div id="animations">
							<input key={index} type="radio" name="animations" onClick={() => changeAnim(index)} defaultChecked={index === arr.length-1 ? true : false}></input><label>{item}</label>
						</div>
					)
					})}
					</div>
				</div>
			</div>
		</>
	);
}
