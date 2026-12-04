# Game Assets

Game-related resources in one place: 3D models, props, characters, environments, textures, materials, asset libraries, game UI references, and useful game resources.

| Name | Link | What it is for | What we can do with it |
|---|---|---|---|
| Game UI Database | https://gameuidatabase.com/ | Gallery of game screens and interfaces | Study menus, HUDs, shops, settings, and game layouts |
| Polyfork — free low-poly 3D model catalog | [Browse 3,836+ models and 39 themed kits](https://polyfork.dev/assets) · [GitHub catalog](https://github.com/lucas-martinic/polyfork-catalog) · [Kits](https://polyfork.dev/assets) · [CLI](https://www.npmjs.com/package/polyfork) · [API / agent guide](https://polyfork.dev/llms.txt) · [Licensing](https://polyfork.dev/licensing) | Searchable low-poly 3D model library for Three.js, games, and web projects; models are available as GLB or parameterized ES modules, with FBX/USD/OBJ options on individual model pages | Browse models and themed kits, fetch assets with `npx polyfork add <id>`, load GLB in engines that support glTF, or customize procedural models through their parameters. The catalog repository is an index, not a copy of the model files |
| Sand3D — 100K+ 3D object datasets | [Sand3D collection](https://huggingface.co/collections/Sandflow/sand3d) · [Explorer](https://huggingface.co/spaces/Sandflow/sand3d-explorer) · [Project website](https://sandflow.ai/sand3d/) · [GitHub library](https://github.com/Sandflow-ai/sand3d) | Large collection of 3D objects reconstructed as editable Python programs; includes furniture, appliances, mechanical parts, assemblies, and articulated objects | Browse objects, inspect their parts and joints, export suitable models for Blender/Three.js/game prototypes, and use the library to generate or modify assets |
| Sand3D Python package | [PyPI](https://pypi.org/project/sand3d/) · [Documentation](https://sand3d.sandflow.ai/) | Python library that builds 3D models through Blender's bpy module | Generate and export models in formats such as GLB, OBJ, STL, and USD-compatible formats |
| Build Your Own 3D Room From 100,000 Free 3D Objects | [Complete step-by-step guide](RESOURCE-GUIDES/BUILD-YOUR-OWN-3D-ROOM.md) · [Original Notion page](https://midi-garment-d51.notion.site/Build-Your-Own-3D-Room-From-100-000-Free-3D-Objects-5cf13d90aa8f8398a8168135db73711b) | Full tutorial for building a Three.js gaming room from Sand3D assets, including setup, object export, materials, lighting, interactive joints, deployment, technical explanation, troubleshooting, and credits | Follow the complete guide, customize the room, and understand how the Sand3D-to-Three.js workflow works |

## Polyfork licensing note

The Polyfork catalog repository contains an index, JSON catalogue, and kit-cover images; the model files remain hosted on Polyfork. The project states that free models may be used commercially and modified without attribution, while mesh files (GLB/FBX/USD/OBJ) are also marked CC BY 4.0 and require their credit line when shared or re-hosted. The `.mjs` source and HD editions are not covered by that CC BY grant. Check the individual model page and current [full licensing terms](https://polyfork.dev/licensing) before use or redistribution.

Send any game or 3D asset resource and it will be added here with a short description and, when it contains substantial instructions, a separate detailed guide.

Check file formats, engine compatibility, and license terms before using or importing assets. The uploaded tutorial describes Sand3D objects as CC BY 4.0 and the code library as Apache-2.0; retain each object's individual attribution as the guide instructs.
