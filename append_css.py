import os
css_path = r"c:\laragon\www\Lazispln\public\css\lazis-new.css"
css_append = """
/* GLOBAL PARTICLES */
.global-particles { position: absolute; inset: 0; z-index: 1; pointer-events: none; overflow: hidden; }
.g-particle { position: absolute; border-radius: 50%; opacity: 0; }
@keyframes floatUp { 0% { transform: translateY(100vh) scale(0); opacity: 0; } 50% { opacity: 1; } 100% { transform: translateY(-20vh) scale(1); opacity: 0; } }
@keyframes floatDiagonal { 0% { transform: translate(0, 100vh) scale(0); opacity: 0; } 50% { opacity: 1; } 100% { transform: translate(20vw, -20vh) scale(1.5); opacity: 0; } }
@keyframes floatSlow { 0% { transform: translateY(100vh) scale(0.5); opacity: 0; } 50% { opacity: 0.5; } 100% { transform: translateY(-10vh) scale(1); opacity: 0; } }
"""
with open(css_path, "a", encoding="utf-8") as f:
    f.write(css_append)
print("CSS Appended")
