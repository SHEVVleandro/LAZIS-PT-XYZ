import os
css_path = r"c:\laragon\www\Lazispln\public\css\kalkulator-zakat.css"
css_append = """
/* ENHANCED EFFECTS (Lightweight) */
.kalk-form-panel, .kalk-result-panel {
    transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), box-shadow 0.3s ease;
}
.kalk-form-panel:hover, .kalk-result-panel:hover {
    transform: translateY(-5px);
    box-shadow: 0 25px 50px rgba(0, 180, 216, 0.08);
}
.calc-input-wrap {
    position: relative;
    overflow: hidden;
    border-radius: 16px;
}
.calc-input-wrap::after {
    content: '';
    position: absolute;
    bottom: 0; left: 0; right: 0; height: 3px;
    background: linear-gradient(90deg, var(--pln-aqua), #0077b6);
    transform: scaleX(0);
    transform-origin: left;
    transition: transform 0.4s ease;
    z-index: 5;
}
.calc-input-wrap:focus-within::after {
    transform: scaleX(1);
}
.btn-calc-main {
    position: relative;
    overflow: hidden;
}
.btn-calc-main::after {
    content: '';
    position: absolute;
    top: 50%; left: 50%;
    width: 300px; height: 300px;
    background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 60%);
    transform: translate(-50%, -50%) scale(0);
    opacity: 0;
    transition: transform 0.5s ease, opacity 0.5s ease;
    border-radius: 50%;
}
.btn-calc-main:hover::after {
    transform: translate(-50%, -50%) scale(1);
    opacity: 1;
}
"""
with open(css_path, "a", encoding="utf-8") as f:
    f.write(css_append)
print("Kalkulator CSS Enhanced")
