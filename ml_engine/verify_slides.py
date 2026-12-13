import pptx

prs = pptx.Presentation('/opt/zakat/ml_engine/Zakat_System_Final_Defense_Presentation.pptx')
print(f"Final Presentation Slide Count: {len(prs.slides)}")
for i, s in enumerate(prs.slides):
    t_shape = s.shapes[7] if len(s.shapes) > 7 and s.shapes[7].has_text_frame else None
    title = t_shape.text_frame.text.strip().replace('\n', ' ') if t_shape else (s.shapes[1].text_frame.text[:40] if len(s.shapes) > 1 and s.shapes[1].has_text_frame else "Slide Title")
    print(f"Slide {i+1:2d} | Title: {title[:60]} | Shapes: {len(s.shapes)}")
