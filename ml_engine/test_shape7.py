import pptx

prs = pptx.Presentation('/opt/zakat/ml_engine/mid_defense_original.pptx')
slide5 = prs.slides[4]
for idx, s in enumerate(slide5.shapes):
    t = s.text_frame.text.strip().replace('\n', ' ') if s.has_text_frame else "[NO TEXT]"
    print(f"Shape {idx} | {t[:40]}")
