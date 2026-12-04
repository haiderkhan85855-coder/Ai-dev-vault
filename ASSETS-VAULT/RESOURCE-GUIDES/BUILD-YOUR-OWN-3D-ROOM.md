# Build Your Own 3D Room From 100,000 Free 3D Objects

## What you need

> • **A computer:** a Mac with Apple Silicon (M1 or newer), or Windows / Linux
• **Python 3.13** (or 3.11). Intel Macs: use Python 3.11
• **Claude Code** (or any coding agent, like Codex or Cursor)
• **About 1 GB of free space:** the first install downloads around 0.5 GB
• **No Blender app, no graphics card, no 3D skills**
• **Time:** about an hour the first time, most of it waiting for installs
> 

---

## What it is

**Sand3D** is a free library of about 100,000 3D objects made by **Sandflow**, a company in Lyon, France. Chairs, desks, monitors, fridges, arcade machines, plants, cars, instruments, toys.

What makes it different from normal 3D models: **every object is written as code.**

A normal 3D model is a frozen shape. If you want to change it, you need to know a 3D program like Blender. In Sand3D, every object is a short **Python program** (Python is a popular programming language, and a program is just a text file of instructions). Every size, colour and part is a value in that text. So you can change one value, or ask an AI to change it for you, and the object updates.

Thousands of them can also **move**. They come with **joints**: a joint is a rule for how a part moves, like a door that swings on a hinge, a drawer that slides out, or a chair back that reclines. That’s how the things in my room open when you click them.

Links: (NOT SPONSORED! xD)

- **Website:** https://sandflow.ai/sand3d/
- **Browse the objects:** https://huggingface.co/spaces/Sandflow/sand3d-explorer
- **The objects (datasets):** https://huggingface.co/collections/Sandflow/sand3d-6aec268fbdcd3bc174236168
- **The code library:** https://github.com/Sandflow-ai/sand3d
- **Licence:** the objects are CC BY 4.0, which means free to use, including commercially, as long as you keep the credit for each object you use. The code library is Apache-2.0 (also free).

---

## What I built

A small gaming room you can spin around in your browser:

- **Their objects** (I didn’t make a single 3D model): a standing desk, a curved gaming monitor, a keyboard, a headset, a joystick, a gaming PC tower, a gaming chair, an arcade cabinet, a drinks fridge, a recliner and a monstera plant
- **One tweak:** I changed the chair cushion colour from dark grey to purple by changing one value in its program
- **What I added around them:** a dark walnut wood floor, textured walls, purple and cyan LED strips, acoustic hexagon panels, a wall TV and monitor showing game screens, a shelf with controllers and game cases, a round rug, a poster, and a neon sign with my name made of glass tubes
- **Click to open:** click an object and its moving parts open (the PC glass panel swings open, the arcade drawer slides out, the chair reclines, the fridge doors swing open)

---

## A few words you’ll see

- **Terminal:** the window where you type commands to your computer. On Mac it’s the app called Terminal. On Windows, use PowerShell.
- **Python program (.py file):** a text file of instructions. Each Sand3D object is one of these.
- **GLB file (.glb):** a common 3D file format that websites can load. It’s one file holding the shape, colours and joints of an object.
- **three.js:** a free, popular code library that shows 3D on a web page. My room page is built with it.
- **Joints:** the rules for how parts move (hinge, slide, spin). Sand3D objects carry these into the GLB file.
- **Local server:** a tiny program that serves your page from your own computer so the browser is allowed to load the 3D files. One command, shown below.

---

# Path A: Let your AI agent do everything

This is how I’d do it if I’d never touched code. You copy each prompt, change the parts in [brackets], and paste it into Claude Code.

## Step 1: Install Claude Code and open a folder

1. Install Claude Code from https://claude.com/claude-code (follow the steps there).
2. Make an empty folder on your Desktop called `my-3d-room`.
3. Open your terminal and type:

```
cd ~/Desktop/my-3d-room
claude
```

**What you’ll see when it works:** Claude Code starts and waits for your message.

## Step 2: Set up Sand3D

Paste this:

```
Set up Sand3D in this folder for me. Check which Python versions I have. Create a virtual environment with Python 3.13 (use 3.11 if I'm on an Intel Mac). Then run pip install sand3d inside it. Sand3D brings Blender's engine as the bpy module, so I don't need the Blender app or a graphics card. When it's done, run a one-line test that imports sand3d and tell me if it worked. Explain anything you need me to do in plain English.
```

A **virtual environment** is a private box for this project’s Python tools, so nothing else on your computer changes.

**What you’ll see when it works:** Claude says sand3d imported fine. The first install downloads about 0.5 GB, so give it a few minutes.

## Step 3: Pick your objects

First, browse yourself. Open the explorer: https://huggingface.co/spaces/Sandflow/sand3d-explorer

- Search or browse by type (chair, desk, monitor, fridge, lamp, plant)
- Click an object to look at it and see its program
- Note the name or id of the ones you like. Ids look like `articraft-rec_office_chair_ebcb...`

Pick 8 to 12 objects. For a gaming room, look for: a desk, a monitor, a chair, a PC tower, a headset, a fridge, an arcade machine, a sofa or recliner, a plant.

> **Tip:** pick objects that have joints (doors, drawers, reclining backs). Those are the ones that open when you click them later.
> 

Then paste this:

```
Get the Sand3D programs for these objects from Sandflow's Hugging Face datasets: [paste your list of names or ids, or describe them: "a standing desk, a curved gaming monitor, a gaming chair, a PC tower, a headset, a joystick, an arcade cabinet, a mini fridge, a recliner, a keyboard, a monstera plant"]. Download only what you need, not the whole dataset. Save each program as its own .py file in a folder called objects, named simply (chair.py, desk.py). Also save an index.json with each object's id, its entry function and its attribution text, because the licence needs the credit for every object I use.
```

**What you’ll see when it works:** an `objects` folder with one `.py` file per object, and an `index.json`.

## Step 4: Turn them into 3D files

```
For every program in the objects folder, run it with sand3d and export it as a .glb file with its joints, into a folder called web/glb. Use s3d.empty_scene() before each one, run the program's entry function, then s3d.export(root, path, trace=True). If an object fails, tell me which one and why, then carry on with the rest.
```

**What you’ll see when it works:** a `web/glb` folder full of `.glb` files, one per object.

## Step 5: Build the room page

```
Build a single web page web/index.html with three.js that shows a gaming room about 4.6 m wide, 4.2 m deep and 2.7 m high, with two walls (back and left) so it looks like a cut-away room. Load every .glb from web/glb and place them like a real gaming setup: desk against the left wall with the monitor, keyboard, headset and joystick on top, PC tower beside the desk, gaming chair in front of the desk, arcade cabinet and fridge along the back wall, recliner on the right. Each object needs its own position and rotation so it faces into the room. Use a slow orbit camera I can drag and zoom, soft shadows, and keep everything in one list at the top of the file so I can move things easily. Then start a local server and tell me the address to open.
```

**What you’ll see when it works:** Claude gives you an address like `http://localhost:8000`. Open it in your browser and you see the room with the objects in place. They’ll look a bit plain at this point. That’s normal, the next step fixes it.

## Step 6: Add textures, RGB lights and the neon sign with YOUR name

```
Now make it look like a real gaming room at night:
1. Materials: Sand3D tags each part with a material kind in its name (oak, steel, aluminium, fabric, plastic, glass, rubber, leather). Upgrade each part to a realistic three.js material by that kind: brushed metal for steel, woven bump for fabric, wood grain for wood, clear glass, glossy plastic.
2. Floor and walls: a dark walnut plank floor and deep navy textured plaster walls. Make the textures in code so nothing needs downloading.
3. Lights: a dark room, purple and cyan LED strips along the top of both walls with coloured point lights, a soft cool main light so objects still read, and a bloom effect so bright things glow.
4. Decor: acoustic hexagon panels on the wall above the desk, a big TV on the back wall and the monitor screens showing a synthwave game image, a floating shelf with controllers and game cases, a round purple rug, a poster.
5. Neon sign on the back wall that says [YOUR NAME] in pink. Make it like a real neon sign: each letter is a bent glass tube (a bright core with a see-through glass sleeve), black caps at the tube ends, a clear acrylic backing plate on four metal standoffs, and a soft glow on the wall behind it.
```

**What you’ll see when it works:** the room turns dark, the LED strips and neon glow, and the objects look like real metal, fabric and wood.

> **Your name in the neon:** if some letters look wrong, tell Claude: “The letter [K] in the neon looks off. Draw each letter as a single smooth tube path like a real neon sign and show me a close-up.”
> 

## Step 7: Make things open on click

```
Make objects open when I click them. The .glb files from Sand3D keep each object's joints in the node data (userData.s3d_joint) with a type (revolute = hinge, prismatic = slide, continuous = spin), an axis and a range. When I click an object, smoothly move all its hinge and slide joints from closed to open, and click again to close. Skip the spinning ones.
```

**What you’ll see when it works:** click the fridge and its doors swing open. Click the PC and its glass side panel swings open. (Tip: if you click the standing desk it rises, so keep the monitor and keyboard on it in the same group, or they will float.) Click the chair and the back reclines. Click again and they close.

## Step 8: Change one value (my chair colour trick)

```
Open objects/chair.py, find the colour of the seat cushion and the headrest, and change it from [#292b2e] to [#8b5cf6] (purple). Don't change anything else. Re-export the chair to web/glb and reload the page.
```

**What you’ll see when it works:** the same chair, now purple. Path B shows exactly which line changed.

Other one-value ideas: make the desk wider, change the fridge door colour, make the monitor bigger. Just tell Claude which object and what you want.

## Step 9: Put it online for free (Vercel)

```
Deploy the web folder to Vercel as a static site so I get a public link. Walk me through creating a free Vercel account if I don't have one, and keep the credits for every object in a small "Credits" note on the page.
```

**What you’ll see when it works:** a link like `my-3d-room.vercel.app` that you can send to anyone.

You’ll create the Vercel account yourself (Claude will point you to the sign-up page). No payment is needed for a small site like this.

---

# Make it your own room

The same steps work for any room. Change the objects and the mood in Steps 3 and 6:

| Room | Objects to look for | Mood for Step 6 |
| --- | --- | --- |
| **Study** | desk with drawers, task lamp, bookshelf, office chair, plant | warm lamp light, light oak floor, cream walls, a window |
| **Creator studio** | ring light, monitor, camera, TV wall mount, recliner | soft white key light, one accent colour LED, neon with your channel name |
| **Café** | bar stools, coffee machine, counter, fridge, plants | warm bulbs, tiles behind the counter, wood floor, neon “OPEN” sign |
| **Kitchen** | fridge, cooktop, chimney hood, oven, stand mixer | daylight through a window, marble counter, white tiles |

> **Tip:** describe the room you actually have (or want) in one sentence at the start of Step 5. Claude places things much better when it knows the story: “a small bedroom studio where I edit videos at night”.
> 

---

# Path B: What’s actually happening

For the curious. This is exactly what I ran.

## 1. The install

```
python3.13 -m venv .venv
source .venv/bin/activate
pip install sand3d
```

`pip install sand3d` also installs `bpy`, which is Blender’s engine as a Python module. That’s the ~0.5 GB download. It runs without the Blender app and without a graphics card. On Windows, the activate line is `.venv\Scripts\activate`.

## 2. Where the programs live

The objects are on Hugging Face as datasets. Each dataset is a big table split into files (Parquet files, a compact table format). Every row is one object, with columns like:

- `program`: the full Python program of the object
- `entry`: the name of the function that builds it (for my chair: `ergonomic_office_chair`)
- `family`: the type of object (office_chair, refrigerator_with_hinged_doors)
- `n_joints`: how many moving parts it has
- `attribution`: the exact credit line you must keep

I downloaded a few of these files (each one 5 to 75 MB, not the whole collection), pulled out the rows I wanted, and saved each `program` as its own `.py` file.

## 3. Running one object

Each object is turned into a 3D file by a tiny script. This is the one I used:

```python
import sys, json, runpy, warnings
warnings.filterwarnings("ignore")
import sand3d as s3d
name, entry, out = sys.argv[1], sys.argv[2], sys.argv[3]
s3d.empty_scene()
ns = runpy.run_path(name)
root = nsentry if entry and entry != "None" else None
if root is None:
    raise SystemExit("no root returned")
s3d.export(root, out, trace=True)
print("ok", out)
```

In plain English: clear the scene, run the object’s program, call its entry function to build it, and export it as a `.glb` with its joints. You run it like this:

```
python run_obj.py gaming_chair.py ergonomic_office_chair gaming_chair.glb
```

## 4. What a program looks like

Here’s the top of the gaming chair. Even if you’ve never read code, you can see the parts and how they move:

```python
def ergonomic_office_chair():
    ...
    s3d.joint("base_to_seat_swivel", seat, f, kind="continuous", axis="+Z")
    s3d.joint("seat_to_back_recline", back, f, kind="revolute", axis="-Y", range=(0, 32))
    s3d.joint("back_to_headrest_slide", headrest, f, kind="prismatic", axis="+Z", range=(0, 100))
```

- The seat **spins** (continuous)
- The back **reclines** up to 32 degrees (revolute = hinge)
- The headrest **slides up** up to 100 mm (prismatic = slide)

Sizes are in millimetres. The seat cushion is `s3d.rect(520, 490, r=60)`: 520 by 490 mm with rounded corners.

## 5. The one-value tweak

Every part gets a material kind and a colour. The seat cushion in the original:

```python
mat(
    s3d.at(
        s3d.extrude("seat_cushion", s3d.rect(520, 490, r=60), 75, both=True), x=75, z=58
    ),
    "fabric",
    "#292b2e",
)
```

My version changes only the colour, `"#292b2e"` (dark grey) to `"#8b5cf6"` (purple). I made the same change to the headrest pad so they match. That’s two identical values in the whole file. Then I re-ran the export, and the purple chair dropped into the room.

Colours are **hex codes**: a `#` and six characters. Search “colour picker” in Google to find the code for any colour.

## 6. The room page

The page is one HTML file plus one JavaScript file (`home.js`), using three.js loaded from a free CDN (a public server for code libraries), so there’s nothing to install for the page itself.

- **Layout:** one list at the top, one line per object: the file, its position (x, z in metres), its rotation in degrees, its height, and an optional size. Moving an object = changing one number on its line.
- **Materials:** Sand3D names each material by kind (`fabric`, `steel`, `oak`, `plastic`, `glass`). The page swaps each one for a realistic three.js material: brushed metal, woven fabric bump, wood grain, clear glass.
- **Textures:** the walnut floor, plaster walls and fabric weave are drawn in code on the page, so nothing is downloaded.
- **Lights:** a dim room, purple and cyan LED strips, six coloured point lights, a soft cool main light with shadows, and a bloom effect so the LEDs, screens and neon glow.
- **The neon sign:** each letter is a path drawn as a tube: a bright inner core plus a slightly wider see-through glass sleeve, with black caps at each tube end, a clear acrylic plate behind it on four chrome standoffs, and a soft pink glow on the wall. The letters are hand-drawn paths (my name only needed S, U, R, Y, A, N, H), so for your name, the agent adds the missing letters.
- **Click to open:** the GLB files keep each joint (type, axis, range). On click, the page moves every hinge and slide joint from 0 to its full range, smoothly.

---

## Pro tips

- **Start with 4 objects, not 12.** A desk, a chair, a monitor and a fridge already make a room. Add more once it works.
- **Light changes everything.** Some objects look plain and grey straight out of the library. Materials, a dark room and a few coloured lights make the biggest difference, more than picking a “better” object.
- **Change values, not shapes.** Colours and sizes are safe one-value tweaks. For bigger changes, paste Sand3D’s API guide into Claude (below).
- **Give Claude the rulebook.** Sand3D’s API guide (`docs/api.md` in their GitHub) fits in about 3,600 tokens, which is short enough to paste into Claude. Then you can ask it to change parts, or even write a new object in the same style.
- **Keep one list for the layout.** If every object’s position lives on one line, you can say “move the fridge 50 cm to the right” and it’s a one-number change.

---

## Be honest with yourself about the limits

- **The objects are stylised.** They’re clean and simple, made of basic shapes. They won’t look like a photo. The look comes from materials and lighting.
- **Some types look plain at first.** Until you add materials, textures and light, many objects are flat grey or dark. That’s normal.
- **The first install is big.** About 0.5 GB, because it brings Blender’s engine.
- **Not every object exports perfectly.** Once in a while one fails or looks odd. Skip it and pick another, there are 100,000.
- **Neon letters are drawn by hand.** Long names or unusual letters may need a round or two of “fix this letter”.

---

## If something goes wrong

- **`pip install sand3d` fails or can’t find a version:** you’re probably on the wrong Python. Check with `python3 --version`. Use Python 3.13 (or 3.11). On an Intel Mac, use 3.11. Tell Claude: “Install Python 3.13 for me and redo the setup in a fresh virtual environment.”
- **An object is facing the wall or lying on its side:** change its rotation. Tell Claude: “The [chair] is facing the wrong way, turn it 90 degrees” (or 180). In my page it’s one number per object.
- **An object is huge or tiny:** tell Claude: “The [recliner] is too big, scale it to 80%”. I scaled a few objects this way too.
- **The page is blank when I double-click index.html:** browsers block 3D files opened straight from your computer. You need a local server. In the `web` folder, run:

```
python3 -m http.server 8000
```

Then open `http://localhost:8000` in your browser.

- **The page loads but shows nothing:** open the browser console (right click, Inspect, Console) and paste the red error message to Claude.
- **Clicking does nothing:** that object may not have joints. Check `n_joints` in your index, or pick an object with doors or drawers.
- **Everything looks grey and flat:** Step 6 didn’t run fully. Ask Claude to upgrade the materials by kind and add the lights again.

---

## Credits and licence

- **Sand3D** by **Sandflow** (Lyon, France): https://sandflow.ai/sand3d/
- **Code library:** https://github.com/Sandflow-ai/sand3d (Apache-2.0)
- **Objects:** Sand3D datasets on Hugging Face (CC BY 4.0). Free to use, including commercially, as long as you keep the attribution for each object you use.
- **Where the credit comes from:** each object has its own `attribution` line in the dataset. Many of the ones I used come from the Articraft set, credited like this: “Articraft Data, Matt Zhou et al., record rec_office_chair_ebcb…, CC BY 4.0; modified: rewritten as a sand3d program”. Keep these lines in a Credits section on your page or in your README.
- **If you change an object** (like my purple chair), say so in the credit: “modified: changed cushion colour”.
- **The room, textures, lights, neon sign and click-to-open:** made by me on top of their objects.

---

That’s the whole thing. If you build your own room, tag me, I really want to see whose name ends up in the neon 🙌
