package com.example.easygymapp;

import android.content.Context;

import com.android.volley.DefaultRetryPolicy;
import com.android.volley.Request;
import com.android.volley.Response;
import com.android.volley.VolleyError;
import com.android.volley.toolbox.StringRequest;

import org.json.JSONArray;
import org.json.JSONException;
import org.json.JSONObject;

import java.nio.charset.StandardCharsets;
import java.util.HashMap;
import java.util.Map;

/** Ponto unico para falar com a API: junta o endereco, o token e o corpo JSON. */
public class Api {

    /**
     * @param path  caminho depois do endereco base, por exemplo "/aula" ou "/user/login"
     * @param body  corpo JSON (pode ser null)
     * @param auth  true = envia o token no cabecalho Authorization: Bearer
     */
    public static void request(Context ctx, int method, String path, JSONObject body, boolean auth,
                               Response.Listener<String> ok, Response.ErrorListener fail) {
        Prefs prefs = new Prefs(ctx);
        String url = prefs.baseUrl() + path;
        // o token e lido ja, para o logout funcionar mesmo apagando a sessao a seguir
        final String token = auth ? prefs.getToken() : null;

        String texto;
        if (body != null) {
            texto = body.toString();
        } else if (method == Request.Method.POST || method == Request.Method.PUT) {
            texto = "{}";
        } else {
            texto = null;
        }
        final String payload = texto;

        StringRequest request = new StringRequest(method, url, ok, fail) {
            @Override
            public Map<String, String> getHeaders() {
                Map<String, String> headers = new HashMap<>();
                headers.put("Accept", "application/json");
                if (token != null) {
                    headers.put("Authorization", "Bearer " + token);
                }
                return headers;
            }

            @Override
            public byte[] getBody() {
                return payload == null ? null : payload.getBytes(StandardCharsets.UTF_8);
            }

            @Override
            public String getBodyContentType() {
                return "application/json; charset=utf-8";
            }
        };
        // 8 segundos de limite, sem repetir o pedido
        request.setRetryPolicy(new DefaultRetryPolicy(8000, 0, 1f));
        VolleySingleton.getInstance(ctx).add(request);
    }

    /** Texto para mostrar ao utilizador a partir de um erro do Volley. */
    public static String errorMessage(Context ctx, VolleyError error) {
        if (error.networkResponse == null) {
            return ctx.getString(R.string.err_network);
        }
        if (error.networkResponse.data != null) {
            String raw = new String(error.networkResponse.data, StandardCharsets.UTF_8).trim();
            try {
                if (raw.startsWith("[")) {
                    // erros de validacao: [{"field":"...","message":"..."}]
                    JSONArray array = new JSONArray(raw);
                    if (array.length() > 0) {
                        return array.getJSONObject(0).optString("message", raw);
                    }
                } else if (raw.startsWith("{")) {
                    String message = new JSONObject(raw).optString("message", "");
                    if (!message.isEmpty()) {
                        return message;
                    }
                }
            } catch (JSONException ignored) {
                // cai para a mensagem generica abaixo
            }
        }
        return ctx.getString(R.string.err_http, error.networkResponse.statusCode);
    }
}