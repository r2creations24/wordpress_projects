<?php

 $bgColor = $attributes['bgColor'];

 $style = "--bg-color: ".$bgColor.";";

?>
<div <?php echo get_block_wrapper_attributes(array("style" => $style)); ?>>
		<canvas id="threejs_canvas" width="450px" height="450px" ></canvas>
		<input type="range" value="7500" min="0" max="10000" step="100" onchange="changeSpotLight(this.value)"/>
		<div id="threejs_example">
			<div class="colors">
				<input type="button" value="Box / Plane Color" onclick="changeMatColorTint()">
				<input type="button" value="Model Color" onclick="changeModelColorTint()">
			</div>
			<p>Choose Animation:</p>
			<div id="animations"></div>
    	</div>
</div>

<!-- <script type="importmap">
			{
				"imports": {
					"three": "./wp-content/plugins/my-custom-blocks/assets/scripts/three.module.min.js"
				}
			}
</script>

<script type="module">

			import * as THREE from 'three';

			import { MTLLoader } from './wp-content/plugins/my-custom-blocks/assets/scripts/MTLLoader.js';
			import { OBJLoader } from './wp-content/plugins/my-custom-blocks/assets/scripts/OBJLoader.js';
			import { OrbitControls } from './wp-content/plugins/my-custom-blocks/assets/scripts/OrbitControls.js'; -->
<script>

			let camera, scene, renderer, spotLight;

			let model, materialBox, materialFloor, box, floor, backwall, sidewall;

			let canvasParent;

			let clock, mixer;

			let lightInt = 7500;

			let currentAnim, idle, old_idle, walk;

			init();

			function init() {
				clock = new THREE.Clock();
				canvasParent = document.getElementById("threejs_example");
				let animSelection = document.getElementById("animations");

				camera = new THREE.PerspectiveCamera( 45, 1, 0.1, 200 );
				camera.aspect = canvasParent.clientWidth / canvasParent.clientWidth;
				
				camera.position.z += 75;
				camera.position.y += 25;
				camera.position.x -= 15;

				// scene

				scene = new THREE.Scene();

				const ambientLight = new THREE.AmbientLight( 0xffffff );
				scene.add( ambientLight );

				spotLight = new THREE.SpotLight( 0xffffff, lightInt );
				spotLight.position.set(-20, 40, 15);
				spotLight.target.position.y += 10;
				spotLight.castShadow = true; 				
				spotLight.angle = Math.PI / 6;
				spotLight.penumbra = 1;
				spotLight.decay = 2;
				spotLight.distance = 100;

				
				spotLight.shadow.mapSize.width = 1024;
				spotLight.shadow.mapSize.height = 1024;
				spotLight.shadow.camera.near = 1;
				spotLight.shadow.camera.far = 10;
				spotLight.shadow.focus = 2; 
				scene.add( spotLight );

				const helper = new THREE.SpotLightHelper( spotLight, 10 );
				scene.add( helper );

				scene.add( camera );


 						const loader = new GLTFLoader().setPath( '<?php echo plugins_url(); ?>/my-custom-blocks/assets/models/' );
						loader.load( 'maximo.gltf', function ( gltf ) {

							model = gltf.scene;

							gltf.scene.traverse( ( object ) => {
								if ( object.isMesh ) {
									// Access the material of the mesh
									console.log( object.material ); 
									object.castShadow = true;
								}
							} );

							mixer = new THREE.AnimationMixer( model );
        
							gltf.animations.forEach( ( clip ) => {
								console.log(clip.name);
								if(clip.name === "idle"){
									idle = mixer.clipAction( clip );
									animSelection.innerHTML += `<input type="radio" onclick="changeIdleAnim()" name="animations" checked><label>${clip.name}</label><br/>`;
								}
								if(clip.name === "old_idle"){
									old_idle = mixer.clipAction( clip );
									animSelection.innerHTML += `<input type="radio" onclick="changeOldIdleAnim()" name="animations"><label>${clip.name}</label><br/>`;
								}
								if(clip.name === "walk"){
									walk = mixer.clipAction( clip );
									animSelection.innerHTML += `<input type="radio" onclick="changeWalkAnim()" name="animations"><label>${clip.name}</label><br/>`;
								}
								
							} );
							animSelection.innerHTML += `<input type="radio" onclick="changeTPose()" id="tpose" name="animations"><label for="tpose">T-Pose</label><br/>`;
							         // plane
							const plane = new THREE.BoxGeometry(20, 20, 1, 1);
							materialFloor = new THREE.MeshPhongMaterial({ color: randomColor() });

							//floor
							floor = new THREE.Mesh(plane, materialFloor);
							floor.position.set(model.position.x, model.position.y-0.5, model.position.z);
							floor.rotation.x = Math.PI / 2 * 45;
							floor.receiveShadow = true;
							scene.add(floor);

							//backwall
							backwall = new THREE.Mesh(plane, materialFloor);
							backwall.position.set(model.position.x, model.position.y + 9, model.position.z - 10);
							//backwall.rotation.x = Math.PI / 2 * 45;
							backwall.receiveShadow = true;
							scene.add(backwall);

							//sidewall
							sidewall = new THREE.Mesh(plane, materialFloor);
							sidewall.position.set(model.position.x + 10, model.position.y + 9, model.position.z);
							sidewall.rotation.y = Math.PI / 2 * 135;
							sidewall.receiveShadow = true;
							scene.add(sidewall);

							const meshBox = new THREE.BoxGeometry(1, 1, 1, 1);
							materialBox = new THREE.MeshPhongMaterial({ color: randomColor() });
							box = new THREE.Mesh(meshBox, materialBox);
							box.position.set(model.position.x, model.position.y + 20, model.position.z-5);
							box.castShadow = true;
							scene.add( box );

							currentAnim = idle;
							currentAnim.play();
							isAnimating = true;
							
							scene.add( model );
							
							animate();
			
						} ); 

				function onProgress( xhr ) {

					if ( xhr.lengthComputable ) {

						const percentComplete = xhr.loaded / xhr.total * 100;
						console.log( 'model ' + percentComplete.toFixed( 2 ) + '% downloaded' );

					}

				}

				function onError() {}

				const useCanvas = document.getElementById("threejs_canvas");
                
				renderer = new THREE.WebGLRenderer( { antialias: true, alpha: true, canvas: useCanvas } );
				renderer.setSize( canvasParent.clientWidth * .50, canvasParent.clientWidth * .50);
				renderer.shadowMap.enabled = true;
        		renderer.shadowMap.type = THREE.PCFSoftShadowMap;

				const controls = new OrbitControls( camera, renderer.domElement );
				controls.minDistance = 4;
				controls.maxDistance = 100;
				controls.addEventListener( 'change', render );

				window.addEventListener( 'resize', onWindowResize );
			}

			function changeLight(value){
				lightInt = value;
				if(pointLight !== null) 
					camera.remove( pointLight );
				
				pointLight = new THREE.PointLight( 0xffffff, lightInt );
				pointLight.castShadow = true;
				camera.add( pointLight );
				
			}

			function changeSpotLight(value){
				lightInt = value;
				spotLight.intensity = lightInt;
			}

			function changeTPose(){
				currentAnim.fadeOut(1.0);				
			}	
		
			function changeWalkAnim(){
				if(currentAnim){
					walk.reset();
					currentAnim.crossFadeTo(walk, 1.0);
					currentAnim = walk;
				} else {
					isAnimating = true;
					currentAnim = walk;
					currentAnim.reset();
					currentAnim.play();
					currentAnim.fadeIn(1.0);
				}
				
				walk.reset();
				walk.play();
				currentAnim.crossFadeTo(walk, 1.0);
				currentAnim = walk;
			}	

			function changeIdleAnim(){
				if(currentAnim){
					idle.reset();
					currentAnim.crossFadeTo(idle, 1.0);
					currentAnim = idle;
				} else {
					currentAnim = idle;
					currentAnim.reset();
					currentAnim.play();
					currentAnim.fadeIn(1.0);
				}
				idle.reset();
				idle.play();
				currentAnim.crossFadeTo(idle, 1.0);
				currentAnim = idle;
			}

			function changeOldIdleAnim(){
				old_idle.reset();
				old_idle.play();
				currentAnim.crossFadeTo(old_idle, 1.0);
				currentAnim = old_idle;
			}		

			function changeModelColorTint(){
				model.traverse(function (child) {
					if (child.isMesh) {
						console.log(child.name);
						// Access the material of the child mesh here
						if(child.name !== "baseobjMesh")
							child.material.color.set(randomColor());
					}
				});
			}

			function changeMatColorTint(){
				box.material.color.set(randomColor());
				floor.material.color.set(randomColor());
			}

			function randomColor(){
				return Math.floor(Math.random() * 0xffffff);
			}

			function onWindowResize() {

				camera.aspect = canvasParent.clientWidth / canvasParent.clientWidth;
				camera.updateProjectionMatrix();

				renderer.setSize( canvasParent.clientWidth * .50, canvasParent.clientWidth * .50 );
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


</script>
