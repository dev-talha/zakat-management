import pptx
from pptx.enum.shapes import MSO_SHAPE_TYPE

prs = pptx.Presentation('/opt/zakat/ml_engine/mid_defense_original.pptx')
print(f'Slide width: {prs.slide_width.inches} inches, height: {prs.slide_height.inches} inches')
print(f'Total slides: {len(prs.slides)}')

for idx, slide in enumerate(prs.slides):
    texts = []
    has_image = False
    for shape in slide.shapes:
        if shape.has_text_frame:
            t = shape.text_frame.text.strip().replace('\n', ' ')
            if t:
                texts.append(t[:40])
        if shape.shape_type == MSO_SHAPE_TYPE.PICTURE:
            has_image = True
    print(f'Slide {idx+1:2d} | Shapes: {len(slide.shapes):2d} | Img: {str(has_image):5s} | First text: {texts[0] if texts else "None"}')
