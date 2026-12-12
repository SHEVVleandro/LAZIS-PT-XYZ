import os
import glob

views_dir = r"c:\laragon\www\Lazispln\resources\views"

def add_particles_to_blade(filepath):
    with open(filepath, 'r', encoding='utf-8') as f:
        content = f.read()

    # Skip if already has particles.js
    if 'particles.js' in content:
        return

    # Add <div id="globalParticles"> inside hero-header-container if not there
    if 'id="globalParticles"' not in content and '<div class="hero-dark-overlay' in content:
        content = content.replace('<div class="hero-dark-overlay"></div>', '<div class="hero-dark-overlay"></div>\n        <div id="globalParticles" class="global-particles"></div>')
        content = content.replace('<div class="hero-dark-overlay kalk-overlay"></div>', '<div class="hero-dark-overlay kalk-overlay"></div>\n        <div id="globalParticles" class="global-particles"></div>')

    # Add script tag before </body>
    if '</body>' in content:
        script_tag = """    <script src="{{ asset('js/particles.js') }}?v=1"></script>\n</body>"""
        content = content.replace('</body>', script_tag)
        
    with open(filepath, 'w', encoding='utf-8') as f:
        f.write(content)

# Find all blade files
blade_files = glob.glob(os.path.join(views_dir, '**', '*.blade.php'), recursive=True)
for f in blade_files:
    add_particles_to_blade(f)
    print(f"Updated {f}")
