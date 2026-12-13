import pptx

prs = pptx.Presentation('/opt/zakat/ml_engine/mid_defense_original.pptx')

for s_num in [1, 2, 12, 17, 22]:
    slide = prs.slides[s_num - 1]
    print(f"\n=================== SLIDE {s_num} ===================")
    for idx, shape in enumerate(slide.shapes):
        shape_type = shape.shape_type
        left = round(shape.left.inches, 2)
        top = round(shape.top.inches, 2)
        w = round(shape.width.inches, 2)
        h = round(shape.height.inches, 2)
        text = shape.text_frame.text.strip().replace('\n', ' // ') if shape.has_text_frame else "[NO TEXT]"
        print(f"Shape {idx} | Type: {shape_type} | pos: ({left}, {top}, w={w}, h={h}) | text: {text[:80]}")
