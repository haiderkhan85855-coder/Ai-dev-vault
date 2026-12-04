# Build Your Own 3D Room From 100,000 Free 3D Objects

**Original source:** [Build Your Own 3D Room From 100,000 Free 3D Objects](https://midi-garment-d51.notion.site/Build-Your-Own-3D-Room-From-100-000-Free-3D-Objects-5cf13d90aa8f8398a8168135db73711b)

> **Capture note:** This is a verbatim capture of the tutorial text that was available from the connected Notion page view. That view exposed the opening build instruction, Steps 6–9, the “Make it your own room” section, and the beginning of “Path B: What’s actually happening”. Steps 1–5 and the remainder of Path B were not exposed in the readable page content, so they are not reconstructed or invented here. The original Notion link above remains the authoritative complete source.

## Opening build instruction

Build a single web page web/index.html with three.js that shows a gaming room about 4.6 m wide, 4.2 m deep and 2.7 m high, with two walls (back and left) so it looks like a cut-away room. Load every .glb from web/glb and place them like a real gaming setup: desk against the left wall with the monitor, keyboard, headset and joystick on top, PC tower beside the desk, gaming chair in front of the desk, arcade cabinet and fridge along the back wall, recliner on the right. Each object needs its own position and rotation so it faces into the room. Use a slow orbit camera I can drag and zoom, soft shadows, and keep everything in one list at the top of the file so I can move things easily. Then start a local server and tell me the address to open.

What you’ll see when it works: Claude gives you an address like http://localhost:8000. Open it in your browser and you see the room with the objects in place. They’ll look a bit plain at this point. That’s normal, the next step fixes it.

## Step 6: Add textures, RGB lights and the neon sign with YOUR name

Now make it look like a real gaming room at night:

1. Materials: Sand3D tags each part with a material kind in its name (oak, steel, aluminium, fabric, plastic, glass, rubber, leather). Upgrade each part to a realistic three.js material by that kind: brushed metal for steel, woven bump for fabric, wood grain for wood, clear glass, glossy plastic.
2. Floor and walls: a dark walnut plank floor and deep navy textured plaster walls. Make the textures in code so nothing needs downloading.
3. Lights: a dark room, purple and cyan LED strips along the top of both walls with coloured point lights, a soft cool main light so objects still read, and a bloom effect so bright things glow.
4. Decor: acoustic hexagon panels on the wall above the desk, a big TV on the back wall and the monitor screens showing a synthwave game image, a floating shelf with controllers and game cases, a round purple rug, a poster.
5. Neon sign on the back wall that says [YOUR NAME] in pink. Make it like a real neon sign: each letter is a bent glass tube (a bright core with a see-through glass sleeve), black caps at the tube ends, a clear acrylic backing plate on four metal standoffs, and a soft glow on the wall behind it.

What you’ll see when it works: the room turns dark, the LED strips and neon glow, and the objects look like real metal, fabric and wood.

Your name in the neon: if some letters look wrong, tell Claude: “The letter [K] in the neon looks off. Draw each letter as a single smooth tube path like a real neon sign and show me a close-up.”

## Step 7: Make things open on click

Make objects open when I click them. The .glb files from Sand3D keep each object's joints in the node data (userData.s3d_joint) with a type (revolute = hinge, prismatic = slide, continuous = spin), an axis and a range. When I click an object, smoothly move all its hinge and slide joints from closed to open, and click again to close. Skip the spinning ones.

What you’ll see when it works: click the fridge and its doors swing open. Click the PC and its glass side panel swings open. (Tip: if you click the standing desk it rises, so keep the monitor and keyboard on it in the same group, or they will float.) Click the chair and the back reclines. Click again and they close.

## Step 8: Change one value (my chair colour trick)

Open objects/chair.py, find the colour of the seat cushion and the headrest, and change it from [#292b2e] to [#8b5cf6] (purple). Don't change anything else. Re-export the chair to web/glb and reload the page.

What you’ll see when it works: the same chair, now purple. Path B shows exactly which line changed.

Other one-value ideas: make the desk wider, change the fridge door colour, make the monitor bigger. Just tell Claude which object and what you want.

## Step 9: Put it online for free (Vercel)

Deploy the web folder to Vercel as a static site so I get a public link. Walk me through creating a free Vercel account if I don't have one, and keep the credits for every object in a small "Credits" note on the page.

What you’ll see when it works: a link like my-3d-room.vercel.app that you can send to anyone.

You’ll create the Vercel account yourself (Claude will point you to the sign-up page). No payment is needed for a small site like this.

## Make it your own room

The same steps work for any room. Change the objects and the mood in Steps 3 and 6:

| Room | Objects to look for | Mood for Step 6 |
|---|---|---|
| Study | desk with drawers, task lamp, bookshelf, office chair, plant | warm lamp light, light oak floor, cream walls, a window |
| Creator studio | ring light, monitor, camera, TV wall mount, recliner | soft white key light, one accent colour LED, neon with your channel name |
| Café | bar stools, coffee machine, counter, fridge, plants | warm bulbs, tiles behind the counter, wood floor, neon “OPEN” sign |
| Kitchen | fridge, cooktop, chimney hood, oven, stand mixer | daylight through a window, marble counter, white tiles |

Tip: describe the room you actually have (or want) in one sentence at the start of Step 5. Claude places things much better when it knows the story: “a small bedroom studio where I edit videos at night”.

## Path B: What’s actually happening

For the curious. This is exactly what I ran.

### 1. The install

```bash
python3.13 -m venv .venv
source .venv/bin/activate
pip install sand3d
```

pip install sand3d also installs bpy, which is Blender’s engine as a Python module. That’s the ~0.5 GB download. It runs without the Blender app and without a graphics card. On Windows, the activate line is .venv\\Scripts\\activate.

### 2. Where the programs live

The objects are on Hugging Face as datasets. Each dataset is a big table split into files (Parquet files, a compact table format). Every row is one object, with columns like:

program: the full Python program of the object
