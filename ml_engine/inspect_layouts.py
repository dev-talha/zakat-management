import pptx

prs = pptx.Presentation('/opt/zakat/ml_engine/mid_defense_original.pptx')
print(f"Total layouts: {len(prs.slide_layouts)}")
for idx, layout in enumerate(prs.slide_layouts):
    print(f"Layout {idx}: {layout.name}")
