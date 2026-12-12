import os
css_path = r"c:\laragon\www\Lazispln\public\css\kalkulator-zakat.css"
css_append = """
/* EXTRA WOW EFFECTS */
.kalk-cards-layout {
    position: relative;
}
.kalk-cards-layout::before {
    content: '';
    position: absolute;
    top: -50px; right: -50px;
    width: 300px; height: 300px;
    background: radial-gradient(circle, rgba(0,180,216,0.1) 0%, transparent 70%);
    z-index: -1;
    border-radius: 50%;
    animation: pulseRing 6s infinite alternate;
}
.kalk-form-panel {
    border: 1px solid rgba(0, 180, 216, 0.15);
    background: linear-gradient(145deg, #ffffff 0%, #f8fafc 100%);
}
.zakat-tab.active {
    position: relative;
    overflow: hidden;
}
.zakat-tab.active::before {
    content: '';
    position: absolute;
    top: -50%; left: -50%;
    width: 200%; height: 200%;
    background: linear-gradient(45deg, transparent, rgba(255,255,255,0.3), transparent);
    transform: rotate(45deg);
    animation: shineTab 3s infinite;
}
@keyframes shineTab {
    0% { left: -100%; top: -100%; }
    20% { left: 100%; top: 100%; }
    100% { left: 100%; top: 100%; }
}
"""
with open(css_path, "a", encoding="utf-8") as f:
    f.write(css_append)
print("Extra effects added")
