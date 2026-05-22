#!/usr/bin/env node
/**
 * scripts/ai_fitting.js — Probador Virtual IA (Google GenAI - Nueva API)
 *
 * Uso:
 *   node scripts/ai_fitting.js <userImagePath> <productImagePath> <outputPath>
 *
 * Salida stdout:
 *   SUCCESS          → imagen generada y guardada en outputPath
 *   ERROR:<mensaje>  → algo falló
 *
 * Requiere:
 *   GEMINI_API_KEY en variables de entorno
 *   npm install @google/genai
 */

import { GoogleGenAI } from '@google/genai';
import * as fs from 'node:fs';
import * as path from 'node:path';

// ── Configuración ─────────────────────────────────────────────────────────────
const MODEL         = 'gemini-3.1-flash-image-preview';
const MAX_RETRIES   = 3;   // Reintentos si Gemini no devuelve imagen
const RETRY_DELAY   = 2000; // ms entre reintentos

// ── Helpers ───────────────────────────────────────────────────────────────────
function getMimeType(filePath) {
    const ext = path.extname(filePath).toLowerCase();
    return {
        '.jpg'  : 'image/jpeg',
        '.jpeg' : 'image/jpeg',
        '.png'  : 'image/png',
        '.webp' : 'image/webp',
    }[ext] ?? 'image/jpeg';
}

function exitError(msg) {
    process.stdout.write(`ERROR:${msg}\n`);
    process.exit(1);
}

function sleep(ms) {
    return new Promise(resolve => setTimeout(resolve, ms));
}

// ── Validación de argumentos ──────────────────────────────────────────────────
const [,, userImagePath, productImagePath, outputPath] = process.argv;

if (!userImagePath || !productImagePath || !outputPath) {
    exitError('Uso: node ai_fitting.js <userImg> <productImg> <outputPath>');
}

for (const fp of [userImagePath, productImagePath]) {
    if (!fs.existsSync(fp)) exitError(`Archivo no encontrado: ${fp}`);
}

const apiKey = process.env.GEMINI_API_KEY;
if (!apiKey) exitError('GEMINI_API_KEY no está definida en el entorno.');

// ── Función principal con reintentos ──────────────────────────────────────────
async function runFitting() {
    const ai = new GoogleGenAI({ apiKey });

    // Leer imágenes → base64
    const userB64    = fs.readFileSync(userImagePath).toString('base64');
    const productB64 = fs.readFileSync(productImagePath).toString('base64');

    const userMime    = getMimeType(userImagePath);
    const productMime = getMimeType(productImagePath);

    // Prompt detallado — crucial para que Gemini haga la edición y no ignore las imágenes
    const prompt = `You are an expert fashion AI. Your task is a virtual clothing try-on.
TASK: Replace the shirt/top worn by the person in IMAGE 1 with the garment shown in IMAGE 2.

RULES (follow all):
1. Keep the person's face, skin tone, hair, body position and background IDENTICAL to IMAGE 1.
2. Realistically fit the garment from IMAGE 2 onto the person's body.
3. Adjust the garment's perspective, proportions, folds, wrinkles and lighting/shadows to match the original photo's lighting.
4. Do NOT add text, watermarks, or any extra elements.
5. Output ONLY the edited photo — no explanations, no split view, no before/after.

Output the result as a single photorealistic image.`;

    for (let attempt = 1; attempt <= MAX_RETRIES; attempt++) {
        process.stderr.write(`[Attempt ${attempt}/${MAX_RETRIES}] Calling Gemini...\n`);

        try {
            // Estructura de contents como array plano (SDK oficial gemini-3.x)
            const contents = [
                { text: prompt },
                // IMAGE 1 — Foto del usuario (modelo)
                {
                    inlineData: {
                        mimeType : userMime,
                        data     : userB64,
                    },
                },
                // IMAGE 2 — Foto del producto (camiseta a probar)
                {
                    inlineData: {
                        mimeType : productMime,
                        data     : productB64,
                    },
                },
            ];

            const response = await ai.models.generateContent({
                model   : MODEL,
                contents : contents,
            });

            // ── Extraer la parte de imagen de la respuesta ────────────────────
            const parts     = response?.candidates?.[0]?.content?.parts ?? [];
            const imagePart = parts.find(p => p.inlineData?.data);

            if (!imagePart) {
                // Gemini respondió solo con texto (rechazo silencioso)
                const textResp = parts.find(p => p.text)?.text ?? '(sin texto)';
                process.stderr.write(`[Attempt ${attempt}] No image in response. Text: ${textResp.slice(0, 200)}\n`);

                if (attempt < MAX_RETRIES) {
                    await sleep(RETRY_DELAY * attempt); // Backoff incremental
                    continue;
                }
                exitError(`Gemini no generó imagen después de ${MAX_RETRIES} intentos. Última respuesta: ${textResp.slice(0, 300)}`);
            }

            // ── Guardar imagen en disco ───────────────────────────────────────
            const outputDir = path.dirname(outputPath);
            if (!fs.existsSync(outputDir)) {
                fs.mkdirSync(outputDir, { recursive: true });
            }

            const buffer = Buffer.from(imagePart.inlineData.data, 'base64');
            fs.writeFileSync(outputPath, buffer);

            // Verificar que el archivo tiene contenido real
            const stats = fs.statSync(outputPath);
            if (stats.size < 5000) { // < 5KB es sospechoso
                process.stderr.write(`[Attempt ${attempt}] Output file suspiciously small (${stats.size} bytes). Retrying...\n`);
                fs.unlinkSync(outputPath); // Borrar el archivo vacío/corrupto

                if (attempt < MAX_RETRIES) {
                    await sleep(RETRY_DELAY * attempt);
                    continue;
                }
                exitError(`Imagen generada demasiado pequeña (${stats.size} bytes) — posible respuesta incorrecta del modelo.`);
            }

            process.stderr.write(`[Attempt ${attempt}] SUCCESS — ${stats.size} bytes → ${outputPath}\n`);
            process.stdout.write('SUCCESS\n');
            process.exit(0);

        } catch (err) {
            process.stderr.write(`[Attempt ${attempt}] Error: ${err?.message ?? err}\n`);

            if (attempt < MAX_RETRIES) {
                await sleep(RETRY_DELAY * attempt);
                continue;
            }
            exitError(`Error tras ${MAX_RETRIES} intentos: ${err?.message ?? err}`);
        }
    }
}

// ── Punto de entrada ──────────────────────────────────────────────────────────
runFitting().catch(err => {
    exitError(err?.message ?? String(err));
});
