import pptx

prs = pptx.Presentation('/opt/zakat/ml_engine/mid_defense_original.pptx')

for s_idx in range(4, 10):
    slide = prs.slides[s_idx]
    print(f"\n--- Slide {s_idx+1} ---")
    for idx, shape in enumerate(slide.shapes):
        t = shape.text_frame.text.strip().replace('\n', ' ') if shape.has_text_frame else "[NO TEXT]"
        print(f"  Shape {idx}: type={shape.shape_type} | pos=({round(shape.left.inches, 2)}, {round(shape.top.inches, 2)}) | {t[:40]}")
