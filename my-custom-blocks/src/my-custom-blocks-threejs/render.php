<?php

 $bgColor = $attributes['bgColor'];

 $style = "--bg-color: ".$bgColor.";";

?>
<div <?php echo get_block_wrapper_attributes(array("style" => $style)); ?>>
    <div class="threejs_example">
		<input type="range" default="20" min="0" max="100" step="1" onchange="changeLight(this.value)"/>
		<input type="button" value="Change Color Tint" onclick="changeColorTint()">
			<canvas id="threejs_canvas" width="450px" height="450px" ></canvas>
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
            let camera, scene, renderer, pointLight;

			let object, material, mesh;

			let canvasParent;

			let lightInt = 20;

			init();

			function init() {
				canvasParent = document.getElementsByClassName("threejs_example")[0];

				camera = new THREE.PerspectiveCamera( 45, window.innerWidth / window.innerHeight, 0.1, 200 );
				camera.aspect = canvasParent.clientWidth / canvasParent.clientWidth;
				camera.updateProjectionMatrix();
				camera.position.z = 6;

				// scene

				scene = new THREE.Scene();
				const ambientLight = new THREE.AmbientLight( 0xffffff );
				scene.add( ambientLight );

				const pointLight = new THREE.PointLight( 0xffffff, lightInt );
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

				//const textureLoader = new THREE.TextureLoader( manager );
				//const texture = textureLoader.load( './wp-content/plugins/my-custom-blocks/assets/models/Bricks101_2K-JPG_Color.jpg', render );
				//const texture2 = textureLoader.load( './wp-content/plugins/my-custom-blocks/assets/models/Bricks101_2K-JPG_Displacement.jpg', render );
				//const texture3 = textureLoader.load( './models/example_normal.jpg', render );
				//texture.colorSpace = THREE.SRGBColorSpace;

								// texture

				const materialLoader = new MTLLoader()
					.setPath('<?php echo plugins_url(); ?>/my-custom-blocks/assets/models/')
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
				loader.load( '<?php echo plugins_url(); ?>/my-custom-blocks/assets/models/cube.obj', function ( obj ) {

					object = obj;
					
				}, onProgress, onError );

				//
                const useCanvas = document.getElementById("threejs_canvas");
                
				renderer = new THREE.WebGLRenderer( { antialias: true, alpha: true, canvas: useCanvas } );
				//renderer.setPixelRatio( window.devicePixelRatio );
				renderer.setSize( canvasParent.clientWidth * .50, canvasParent.clientWidth * .50);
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

				camera.aspect = canvasParent.clientWidth / canvasParent.clientWidth;
				camera.updateProjectionMatrix();

				renderer.setSize( canvasParent.clientWidth * .50, canvasParent.clientWidth * .50 );

			}

			function render() {

				renderer.render( scene, camera );

			}

			function changeLight(value){
				lightInt = value;
				if(pointLight !== null) 
					camera.remove( pointLight );
				
				pointLight = new THREE.PointLight( 0xffffff, lightInt );
				camera.add( pointLight );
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


</script>
