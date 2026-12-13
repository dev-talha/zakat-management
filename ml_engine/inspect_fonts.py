import pptx
from pptx.dml.color import RGBColor

prs = pptx.Presentation('/opt/zakat/ml_engine/mid_defense_original.pptx')

slide = prs.slides[1] # Outline slide
for shape in slide.shapes:
    if shape.has_text_frame:
        for p in shape.text_frame.paragraphs:
            if p.text:
                font = p.font
                color = "default"
                if font.color and font.color.type == 1: # RGB
                    color = str(font.color.rgb)
                print(f"Text: '{p.text[:30]}' | Font: {font.name} | Size: {font.size.pt if font.size else 'None'} | Color: {color} | Bold: {font.bold}")
