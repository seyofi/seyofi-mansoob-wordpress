// A modern villa that rises from its drawing. Plain WebGL, no libraries.
// Units are metres; y is up. `progress` 0..1 goes drawing -> structure -> lights -> handover.
(() => {
  const STONE = 0, SLAB = 1, WOOD = 2, DARK = 3, GLASS = 4, LED = 5, WATER = 6, LEAF = 7, TRUNK = 8, RAIL = 9, PAVE = 10;

  const solid = [];   // x y z nx ny nz material
  const rail = [];
  const edges = [];   // x y z

  const tri = (out, a, b, c, n, m) => { for (const p of [a, b, c]) out.push(p[0], p[1], p[2], n[0], n[1], n[2], m); };
  const quad = (out, a, b, c, d, n, m) => { tri(out, a, b, c, n, m); tri(out, a, c, d, n, m); };

  function box(x0, y0, z0, x1, y1, z1, m, outline = true) {
    const out = m === RAIL ? rail : solid;
    const p = (i) => [i & 1 ? x1 : x0, i & 2 ? y1 : y0, i & 4 ? z1 : z0];
    quad(out, p(4), p(5), p(7), p(6), [0, 0, 1], m);
    quad(out, p(1), p(0), p(2), p(3), [0, 0, -1], m);
    quad(out, p(5), p(1), p(3), p(7), [1, 0, 0], m);
    quad(out, p(0), p(4), p(6), p(2), [-1, 0, 0], m);
    quad(out, p(6), p(7), p(3), p(2), [0, 1, 0], m);
    quad(out, p(0), p(1), p(5), p(4), [0, -1, 0], m);
    if (!outline) return;
    for (const [a, b] of [[0, 1], [1, 3], [3, 2], [2, 0], [4, 5], [5, 7], [7, 6], [6, 4], [0, 4], [1, 5], [2, 6], [3, 7]]) edges.push(...p(a), ...p(b));
  }

  function palm(x, z, height) {
    const steps = 7;
    for (let i = 0; i < steps; i++) {
      const s = 0.17 - i * 0.008, dx = Math.sin(i * 0.5) * 0.06;
      box(x + dx - s, (height / steps) * i, z - s, x + dx + s, (height / steps) * (i + 0.92), z + s, TRUNK, false);
    }
    for (let k = 0; k < 11; k++) {
      const a = (k / 11) * Math.PI * 2 + (k % 2) * 0.15, cx = Math.cos(a), cz = Math.sin(a);
      let r = 0, y = height, w = 0.26;
      for (let i = 0; i < 4; i++) {
        const r2 = r + 0.52, y2 = y + 0.34 - i * 0.26 - (k % 3) * 0.04, w2 = w * 0.68;
        quad(solid, [x + cx * r - cz * w, y, z + cz * r + cx * w], [x + cx * r + cz * w, y, z + cz * r - cx * w],
          [x + cx * r2 + cz * w2, y2, z + cz * r2 - cx * w2], [x + cx * r2 - cz * w2, y2, z + cz * r2 + cx * w2], [0, 1, 0], LEAF);
        r = r2; y = y2; w = w2;
      }
    }
  }

  function villa() {
    box(-6.1, 0, -4.6, 5.7, 0.12, 4.9, PAVE);
    // ground floor: stone wing, glazed hall, timber entrance
    box(-5.5, 0.12, -4, -1.5, 3.4, 3.2, STONE);
    box(-1.5, 0.12, -4, 4.5, 3.4, 2.6, GLASS);
    box(-1.45, 0.36, 2.6, 0.15, 3.1, 2.8, WOOD);
    box(-0.16, 1.2, 2.8, -0.08, 2.1, 2.86, LED, false);
    for (let x = 0.9; x < 4.5; x += 1.2) box(x, 0.12, 2.6, x + 0.07, 3.4, 2.68, DARK, false);
    for (let y = 0.9; y < 3.1; y += 0.42) box(-5.52, y, -0.4, -5.46, y + 0.06, 2.4, DARK, false);
    box(-4.6, 0.9, 3.2, -4.2, 2.9, 3.24, GLASS);
    box(-3.3, 0.9, 3.2, -2.9, 2.9, 3.24, GLASS);
    box(-2.2, 0.12, 3.2, 0.8, 0.24, 5.2, SLAB);
    box(-2.0, 0.24, 2.8, 0.6, 0.36, 4.4, SLAB);
    // first slab and its light line
    box(-5.8, 3.4, -4.3, 5.1, 3.75, 3.8, SLAB);
    box(-5.8, 3.34, 3.72, 5.1, 3.4, 3.8, LED, false);
    box(5.02, 3.34, -4.3, 5.1, 3.4, 3.8, LED, false);
    // first floor: glass volume, stone tower, timber fins, balcony
    box(-3.2, 3.75, -3.6, 4.8, 6.9, 3.0, GLASS);
    box(-5.5, 3.75, -4, -3.2, 7.35, 1.8, STONE);
    box(-5.65, 7.35, -4.15, -3.05, 7.6, 1.95, DARK);
    box(-4.5, 4.3, 1.8, -4.15, 6.7, 1.86, LED, false);
    for (let x = -3.1; x < -0.4; x += 0.3) box(x, 3.75, 3.0, x + 0.11, 6.9, 3.38, WOOD, false);
    box(-3.2, 3.75, 3.0, -0.35, 3.85, 3.42, DARK);
    box(-0.2, 3.75, 3.0, 5.0, 3.86, 4.3, SLAB);
    box(-0.2, 3.86, 4.26, 5.0, 4.9, 4.3, RAIL);
    box(4.96, 3.86, 3.0, 5.0, 4.9, 4.3, RAIL);
    for (const x of [1.4, 3.1, 4.76]) box(x, 3.86, 3.0, x + 0.06, 6.9, 3.06, DARK, false);
    // roof, pergola, stair room, glass parapet
    box(-3.5, 6.9, -3.9, 5.3, 7.22, 3.9, SLAB);
    box(-3.5, 6.84, 3.82, 5.3, 6.9, 3.9, LED, false);
    box(5.22, 6.84, -3.9, 5.3, 6.9, 3.9, LED, false);
    for (const [x, z] of [[0.6, -2.4], [4.3, -2.4], [0.6, 1.2], [4.3, 1.2]]) box(x, 7.22, z, x + 0.14, 8.75, z + 0.14, WOOD, false);
    for (let x = 0.55; x < 4.5; x += 0.38) box(x, 8.75, -2.55, x + 0.13, 8.86, 1.5, WOOD, false);
    box(1.4, 7.22, -1.4, 3.4, 7.62, -0.3, SLAB);
    box(-2.7, 7.22, -3.3, -0.7, 9.0, -1.2, DARK);
    box(-3.5, 7.22, 3.84, 5.3, 8.0, 3.88, RAIL);
    // pool with a lit base
    box(6.2, 0, -0.9, 9.8, 0.34, 5.3, SLAB);
    quad(solid, [6.45, 0.35, 5.05], [9.55, 0.35, 5.05], [9.55, 0.35, -0.65], [6.45, 0.35, -0.65], [0, 1, 0], WATER);
    box(6.2, 0, 5.3, 9.8, 0.08, 5.38, LED, false);
    box(9.8, 0, -0.9, 9.88, 0.08, 5.38, LED, false);
    // garden wall, planting, palms
    box(-7.3, 0, -3.4, -6.8, 0.95, 5.6, STONE);
    box(-6.8, 0, 5.45, -2.6, 0.5, 5.9, DARK);
    for (let x = -6.5; x < -2.8; x += 0.55) box(x, 0.5, 5.5, x + 0.36, 0.78 + (x % 0.3), 5.85, LEAF, false);
    for (let x = 1.4; x < 5.4; x += 0.62) box(x, 0.12, 4.45, x + 0.34, 0.45, 4.78, LEAF, false);
    palm(-8.2, 4.2, 5.6);
    palm(-8.4, 0.6, 4.4);
    palm(8.6, -3.4, 5.0);
  }

  /** The drawing on the ground, 36 m x 36 m. White on black; the shader tints it. */
  function drawing() {
    const size = 1024, k = size / 36;
    const c = Object.assign(document.createElement('canvas'), { width: size, height: size });
    const g = c.getContext('2d');
    const X = (x) => (x + 18) * k, Z = (z) => (z + 18) * k;
    g.fillStyle = '#000';
    g.fillRect(0, 0, size, size);
    const line = (x0, z0, x1, z1, a = 1, w = 1.4) => {
      g.strokeStyle = `rgba(255,255,255,${a})`;
      g.lineWidth = w;
      g.beginPath();
      g.moveTo(X(x0), Z(z0));
      g.lineTo(X(x1), Z(z1));
      g.stroke();
    };
    const rect = (x0, z0, x1, z1, a, w) => { line(x0, z0, x1, z0, a, w); line(x1, z0, x1, z1, a, w); line(x1, z1, x0, z1, a, w); line(x0, z1, x0, z0, a, w); };
    for (let i = -18; i <= 18; i++) {
      const a = i % 5 === 0 ? 0.2 : 0.08;
      line(i, -18, i, 18, a, 1);
      line(-18, i, 18, i, a, 1);
    }
    rect(-5.5, -4, 4.5, 3.2, 0.95, 3.5);
    rect(-5.2, -3.7, 4.2, 2.9, 0.5, 1.2);
    line(-1.5, -4, -1.5, 3.2, 0.9, 2.5);
    line(-5.5, -0.6, -1.5, -0.6, 0.8, 2);
    line(1.6, -4, 1.6, -0.8, 0.8, 2);
    for (let i = 0; i < 9; i++) line(-5.2, -3.7 + i * 0.3, -3.6, -3.7 + i * 0.3, 0.55, 1);
    for (const [x, z, r, a0] of [[-1.5, 1.8, 0.9, 0], [-1.5, -1.6, 0.8, 0], [1.6, -1.8, 0.8, Math.PI]]) {
      g.strokeStyle = 'rgba(255,255,255,.5)';
      g.lineWidth = 1.2;
      g.beginPath();
      g.arc(X(x), Z(z), r * k, a0, a0 + Math.PI / 2);
      g.stroke();
    }
    rect(6.2, -0.9, 9.8, 5.3, 0.85, 2);
    rect(6.45, -0.65, 9.55, 5.05, 0.5, 1);
    rect(-8.8, -6.4, 11, 7.2, 0.4, 1.4);
    // dimension lines
    const dim = (x0, z0, x1, z1, label) => {
      line(x0, z0, x1, z1, 0.75, 1.2);
      for (const [x, z] of [[x0, z0], [x1, z1]]) line(x - 0.18, z + 0.18, x + 0.18, z - 0.18, 0.9, 2);
      g.save();
      g.translate(X((x0 + x1) / 2), Z((z0 + z1) / 2));
      if (x0 === x1) g.rotate(-Math.PI / 2);
      g.fillStyle = 'rgba(255,255,255,.85)';
      g.font = '600 17px sans-serif';
      g.textAlign = 'center';
      g.fillText(label, 0, -6);
      g.restore();
    };
    dim(-5.5, 7.9, 4.5, 7.9, '10.00');
    dim(6.2, 7.9, 9.8, 7.9, '3.60');
    dim(-9.7, -4, -9.7, 3.2, '7.20');
    g.direction = 'rtl';
    g.textAlign = 'right';
    g.fillStyle = 'rgba(255,255,255,.8)';
    g.font = '700 17px Alexandria, sans-serif';
    g.fillText('منسوب · مخطط الدور الأرضي', X(0.4), Z(-8.4));
    g.font = '400 13px "IBM Plex Sans Arabic", sans-serif';
    g.fillText('رسم توضيحي، ليس للتنفيذ', X(0.4), Z(-7.7));
    rect(-8.8, -9.1, 0.8, -7.3, 0.45, 1.2);
    return c;
  }

  const VS = `attribute vec3 aPos; attribute vec3 aNormal; attribute float aMat;
    uniform mat4 uVP; varying vec3 vPos; varying vec3 vNormal; varying float vMat;
    void main() { vPos = aPos; vNormal = aNormal; vMat = aMat; gl_Position = uVP * vec4(aPos, 1.0); }`;

  const FS = `precision mediump float;
    varying vec3 vPos; varying vec3 vNormal; varying float vMat;
    uniform vec3 uCam, uStone, uSlab, uWood; uniform float uSolid, uLight, uTime, uAlpha;
    float hash(vec2 p) { return fract(sin(dot(p, vec2(41.3, 289.1))) * 4375.5453); }
    bool is(float m) { return abs(vMat - m) < 0.5; }
    void main() {
      if (vPos.y > uSolid) discard;
      vec3 n = normalize(vNormal), v = normalize(uCam - vPos);
      if (dot(n, v) < 0.0) n = -n;
      vec3 sun = normalize(vec3(0.45, 0.75, 0.55));
      vec3 base = is(0.0) ? uStone : is(1.0) ? uSlab : is(2.0) ? uWood : is(3.0) ? vec3(0.11, 0.12, 0.14)
        : is(7.0) ? vec3(0.2, 0.42, 0.27) : is(8.0) ? vec3(0.33, 0.25, 0.17) : vec3(0.27, 0.28, 0.29);
      vec3 hemi = mix(vec3(0.17, 0.18, 0.22), vec3(0.48, 0.57, 0.74), n.y * 0.5 + 0.5);
      vec3 col = base * (hemi + vec3(0.78, 0.72, 0.66) * max(dot(n, sun), 0.0) * 0.62);
      // light washing down the walls under each slab, and up from the garden
      float wash = step(vPos.y, 3.42) * exp(-(3.4 - vPos.y) * 1.5) + step(3.7, vPos.y) * step(vPos.y, 6.92) * exp(-(6.9 - vPos.y) * 1.5) + exp(-vPos.y * 2.6) * 0.45;
      col += base * vec3(1.0, 0.62, 0.3) * wash * uLight * (1.0 - abs(n.y)) * 1.05;
      if (is(0.0)) col *= 0.94 + 0.06 * step(0.04, fract(vPos.y / 0.62)) + 0.03 * hash(floor(vec2((vPos.x + vPos.z) / 1.3, vPos.y / 0.62)));
      if (is(2.0)) col *= 0.86 + 0.2 * hash(floor(vec2((vPos.x + vPos.z) * 7.0, 1.0)));
      if (is(4.0)) {
        float along = abs(n.x) > 0.5 ? vPos.z : vPos.x;
        float fresnel = pow(1.0 - max(dot(n, v), 0.0), 2.0);
        vec3 sky = mix(vec3(0.05, 0.09, 0.15), vec3(0.3, 0.43, 0.62), clamp(fresnel + n.y * 0.4 + vPos.y * 0.028, 0.0, 1.0));
        float room = hash(floor(vec2(along / 2.3, vPos.y / 3.4)));
        float height = fract((vPos.y - 0.12) / 3.35);
        vec3 inside = vec3(1.0, 0.76, 0.47) * (0.66 + 0.46 * room) * (0.68 + 0.52 * height * height);
        inside *= 1.0 - 0.45 * step(height, 0.26) * step(0.55, hash(floor(vec2(along / 0.8, vPos.y / 3.4))));
        inside *= 0.82 + 0.18 * smoothstep(0.0, 0.5, abs(fract(along / 1.15) - 0.5));
        col = mix(sky, inside, uLight * 0.93) + sky * fresnel * 0.45;
        col += vec3(0.7, 0.8, 1.0) * pow(max(dot(reflect(-sun, n), v), 0.0), 24.0) * 0.35;
        col *= 1.0 - 0.86 * max(step(fract(along / 1.15), 0.05), step(abs(height - 0.7), 0.012));
      }
      if (is(5.0)) col = mix(vec3(0.3, 0.26, 0.2), vec3(1.0, 0.82, 0.55), uLight) * 1.12;
      if (is(6.0)) {
        float w = sin(vPos.x * 5.0 + uTime * 1.5 + sin(vPos.z * 2.0)) * sin(vPos.z * 3.6 + uTime * 1.1);
        col = mix(vec3(0.02, 0.17, 0.27), vec3(0.08, 0.52, 0.68), 0.5 + 0.32 * w) + vec3(0.05, 0.28, 0.32) * uLight;
        col += vec3(0.5, 0.8, 0.9) * smoothstep(0.86, 1.0, w) * 0.35;
      }
      if (is(9.0)) col = vec3(0.55, 0.72, 0.86) + vec3(0.3, 0.18, 0.05) * uLight;
      // the survey level line at the height built so far
      float front = (1.0 - smoothstep(0.0, 0.16, uSolid - vPos.y)) * step(uSolid, 9.6);
      col = mix(col, vec3(1.0, 0.7, 0.3), front);
      gl_FragColor = vec4(col, is(9.0) ? 0.2 : uAlpha);
    }`;

  const LINE_VS = `attribute vec3 aPos; uniform mat4 uVP; varying float vY; void main() { vY = aPos.y; gl_Position = uVP * vec4(aPos, 1.0); }`;
  const LINE_FS = `precision mediump float; varying float vY; uniform float uEdge, uSolid, uAlpha;
    void main() {
      if (vY > uEdge) discard;
      float front = (1.0 - smoothstep(0.0, 0.5, uEdge - vY)) * step(uEdge, 9.6);
      vec3 col = mix(vec3(0.62, 0.86, 1.0), vec3(1.0, 0.74, 0.36), front);
      gl_FragColor = vec4(col, uAlpha * (vY > uSolid ? 0.85 : 0.1));
    }`;

  const GROUND_VS = `attribute vec3 aPos; uniform mat4 uVP; varying vec3 vPos; void main() { vPos = aPos; gl_Position = uVP * vec4(aPos, 1.0); }`;
  const GROUND_FS = `precision mediump float; varying vec3 vPos; uniform sampler2D uMap; uniform float uLight, uSpill;
    void main() {
      float r = length(vPos.xz * vec2(0.9, 1.0));
      if (uSpill > 0.5) {
        float glow = exp(-length((vPos.xz - vec2(0.5, 3.0)) * vec2(0.17, 0.24))  * 2.0) + exp(-length(vPos.xz - vec2(8.0, 2.2)) * 0.55) * 0.5;
        gl_FragColor = vec4(vec3(1.0, 0.6, 0.27) * glow * uLight * 0.5, 1.0);
        return;
      }
      float ink = texture2D(uMap, vPos.xz / 36.0 + 0.5).r;
      float shade = 1.0 - 0.55 * exp(-max(length(max(abs(vPos.xz - vec2(-0.2, 0.1)) - vec2(5.6, 4.2), 0.0)), 0.0) * 0.8);
      vec3 col = mix(vec3(0.045, 0.135, 0.2), vec3(0.55, 0.8, 0.95), ink * (1.0 - uLight * 0.45)) * shade;
      float a = 1.0 - smoothstep(8.0, 18.0, r);
      gl_FragColor = vec4(col, a);
    }`;

  const FACADES = [
    { stone: [0.74, 0.65, 0.52], slab: [0.9, 0.87, 0.82], wood: [0.55, 0.34, 0.2] },
    { stone: [0.9, 0.89, 0.86], slab: [0.95, 0.94, 0.92], wood: [0.66, 0.48, 0.32] },
    { stone: [0.24, 0.25, 0.28], slab: [0.8, 0.78, 0.73], wood: [0.66, 0.4, 0.2] },
  ];

  const clamp = (x) => Math.min(1, Math.max(0, x));
  const ramp = (a, b, x) => { const t = clamp((x - a) / (b - a)); return t * t * (3 - 2 * t); };
  const mix = (a, b, t) => a + (b - a) * t;

  window.mansoobVilla = (canvas) => {
    const gl = canvas.getContext('webgl', { antialias: true, alpha: true });
    if (!gl) return null;

    villa();

    const program = (vs, fs) => {
      const p = gl.createProgram();
      for (const [type, source] of [[gl.VERTEX_SHADER, vs], [gl.FRAGMENT_SHADER, fs]]) {
        const s = gl.createShader(type);
        gl.shaderSource(s, source);
        gl.compileShader(s);
        if (!gl.getShaderParameter(s, gl.COMPILE_STATUS)) throw new Error(gl.getShaderInfoLog(s));
        gl.attachShader(p, s);
      }
      gl.linkProgram(p);
      const at = {}, u = {};
      return {
        p,
        a: (name) => (at[name] ??= gl.getAttribLocation(p, name)),
        u: (name) => (u[name] ??= gl.getUniformLocation(p, name)),
      };
    };
    const buffer = (data) => {
      const b = gl.createBuffer();
      gl.bindBuffer(gl.ARRAY_BUFFER, b);
      gl.bufferData(gl.ARRAY_BUFFER, new Float32Array(data), gl.STATIC_DRAW);
      return b;
    };

    const main = program(VS, FS), lines = program(LINE_VS, LINE_FS), ground = program(GROUND_VS, GROUND_FS);
    const buffers = {
      solid: buffer(solid),
      rail: buffer(rail),
      edges: buffer(edges),
      ground: buffer([-18, -0.02, 18, 18, -0.02, 18, 18, -0.02, -18, -18, -0.02, 18, 18, -0.02, -18, -18, -0.02, -18]),
    };

    const texture = gl.createTexture();
    const paint = () => {
      gl.bindTexture(gl.TEXTURE_2D, texture);
      gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGB, gl.RGB, gl.UNSIGNED_BYTE, drawing());
      gl.generateMipmap(gl.TEXTURE_2D);
      gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR_MIPMAP_LINEAR);
      gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
      gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
      const aniso = gl.getExtension('EXT_texture_filter_anisotropic');
      if (aniso) gl.texParameterf(gl.TEXTURE_2D, aniso.TEXTURE_MAX_ANISOTROPY_EXT, 8);
    };
    paint();
    document.fonts?.ready.then(paint); // the title on the drawing uses the site's fonts

    const state = { progress: 0, px: 0, py: 0, facade: 0, colors: structuredClone(FACADES[0]) };

    const size = () => {
      const ratio = Math.min(window.devicePixelRatio || 1, 1.75);
      const w = Math.round(canvas.clientWidth * ratio), h = Math.round(canvas.clientHeight * ratio);
      if (w && h && (canvas.width !== w || canvas.height !== h)) {
        canvas.width = w;
        canvas.height = h;
      }
    };

    // Column-major projection x view, with the picture shifted aside to leave room for the text.
    const camera = (yaw, pitch, dist, shiftX, shiftY) => {
      const target = [0.4, 3.3, 0.6];
      const eye = [
        target[0] + Math.sin(yaw) * Math.cos(pitch) * dist,
        target[1] + Math.sin(pitch) * dist,
        target[2] + Math.cos(yaw) * Math.cos(pitch) * dist,
      ];
      const norm = (v) => { const l = Math.hypot(...v); return v.map((x) => x / l); };
      const cross = (a, b) => [a[1] * b[2] - a[2] * b[1], a[2] * b[0] - a[0] * b[2], a[0] * b[1] - a[1] * b[0]];
      const dot = (a, b) => a[0] * b[0] + a[1] * b[1] + a[2] * b[2];
      const f = norm(target.map((t, i) => t - eye[i]));
      const s = norm(cross(f, [0, 1, 0]));
      const u = cross(s, f);
      const view = [s[0], u[0], -f[0], 0, s[1], u[1], -f[1], 0, s[2], u[2], -f[2], 0, -dot(s, eye), -dot(u, eye), dot(f, eye), 1];
      const t = 1 / Math.tan((30 * Math.PI) / 360), near = 1, far = 200;
      const proj = [t / (canvas.width / canvas.height), 0, 0, 0, 0, t, 0, 0, shiftX, shiftY, (far + near) / (near - far), -1, 0, 0, (2 * far * near) / (near - far), 0];
      const vp = new Float32Array(16);
      for (let c = 0; c < 4; c++) for (let r = 0; r < 4; r++) for (let k = 0; k < 4; k++) vp[c * 4 + r] += proj[k * 4 + r] * view[c * 4 + k];
      return { vp, eye };
    };

    const attrib = (prog, name, count, stride, offset) => {
      const at = prog.a(name);
      gl.enableVertexAttribArray(at);
      gl.vertexAttribPointer(at, count, gl.FLOAT, false, stride, offset);
    };
    const use = (prog, buf) => {
      gl.useProgram(prog.p);
      for (let i = 0; i < 3; i++) gl.disableVertexAttribArray(i);
      gl.bindBuffer(gl.ARRAY_BUFFER, buf);
    };

    function render(time) {
      size();
      const p = state.progress;
      const wide = canvas.width / canvas.height;
      const side = wide > 1.15;
      const yaw = mix(-0.72, 0.5, ramp(0, 1, p)) + state.px * 0.16 + Math.sin(time * 0.00022) * 0.035;
      const pitch = mix(0.74, 0.2, ramp(0.1, 0.92, p)) + state.py * 0.05;
      const dist = mix(43, 36.5, p) * (side ? Math.max(1, 1.6 / wide) : Math.max(1.12, 0.98 / wide));
      const { vp, eye } = camera(yaw, pitch, dist, side ? 0.4 : 0, side ? 0.03 : -0.22);

      const build = ramp(0.2, 0.68, p);
      const solidH = build >= 1 ? 20 : build <= 0 ? -1 : build * 9.2;
      const edge = ramp(0.0, 0.24, p);
      const edgeH = edge >= 1 ? 20 : edge * 9.3;
      const light = ramp(0.64, 0.86, p);
      const goal = FACADES[state.facade];
      for (const key of ['stone', 'slab', 'wood']) state.colors[key] = state.colors[key].map((v, i) => v + (goal[key][i] - v) * 0.12);

      gl.viewport(0, 0, canvas.width, canvas.height);
      gl.clearColor(0, 0, 0, 0);
      gl.clear(gl.COLOR_BUFFER_BIT | gl.DEPTH_BUFFER_BIT);
      gl.enable(gl.BLEND);
      gl.blendFuncSeparate(gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA, gl.ONE, gl.ONE_MINUS_SRC_ALPHA);

      // the drawing
      use(ground, buffers.ground);
      attrib(ground, 'aPos', 3, 12, 0);
      gl.uniformMatrix4fv(ground.u('uVP'), false, vp);
      gl.uniform1f(ground.u('uLight'), light);
      gl.uniform1f(ground.u('uSpill'), 0);
      gl.disable(gl.DEPTH_TEST);
      gl.drawArrays(gl.TRIANGLES, 0, 6);
      gl.uniform1f(ground.u('uSpill'), 1);
      gl.blendFuncSeparate(gl.ONE, gl.ONE, gl.ZERO, gl.ONE); // light adds colour, not coverage
      gl.drawArrays(gl.TRIANGLES, 0, 6);
      gl.blendFuncSeparate(gl.SRC_ALPHA, gl.ONE_MINUS_SRC_ALPHA, gl.ONE, gl.ONE_MINUS_SRC_ALPHA);

      // the building
      gl.enable(gl.DEPTH_TEST);
      const draw = (buf, count, alpha) => {
        use(main, buf);
        attrib(main, 'aPos', 3, 28, 0);
        attrib(main, 'aNormal', 3, 28, 12);
        attrib(main, 'aMat', 1, 28, 24);
        gl.uniformMatrix4fv(main.u('uVP'), false, vp);
        gl.uniform3fv(main.u('uCam'), eye);
        gl.uniform3fv(main.u('uStone'), state.colors.stone);
        gl.uniform3fv(main.u('uSlab'), state.colors.slab);
        gl.uniform3fv(main.u('uWood'), state.colors.wood);
        gl.uniform1f(main.u('uSolid'), solidH);
        gl.uniform1f(main.u('uLight'), light);
        gl.uniform1f(main.u('uTime'), time * 0.001);
        gl.uniform1f(main.u('uAlpha'), alpha);
        gl.drawArrays(gl.TRIANGLES, 0, count);
      };
      gl.enable(gl.POLYGON_OFFSET_FILL);
      gl.polygonOffset(1, 1);
      draw(buffers.solid, solid.length / 7, 1);
      gl.disable(gl.POLYGON_OFFSET_FILL);

      use(lines, buffers.edges);
      attrib(lines, 'aPos', 3, 12, 0);
      gl.uniformMatrix4fv(lines.u('uVP'), false, vp);
      gl.uniform1f(lines.u('uEdge'), edgeH);
      gl.uniform1f(lines.u('uSolid'), solidH);
      gl.uniform1f(lines.u('uAlpha'), 0.9);
      gl.drawArrays(gl.LINES, 0, edges.length / 3);

      gl.depthMask(false);
      draw(buffers.rail, rail.length / 7, 1);
      gl.depthMask(true);
    }

    return {
      render,
      set progress(value) { state.progress = clamp(value); },
      pointer(x, y) { state.px = x; state.py = y; },
      facade(i) { state.facade = FACADES[i] ? i : 0; },
      level: () => ramp(0.2, 0.68, state.progress) * 7.2,
    };
  };
})();
